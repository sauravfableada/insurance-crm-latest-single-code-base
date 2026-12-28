<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PersonalWhatsappService
{
    public static function isEnabled(): bool
    {
        $sendMode = Setting::where('key', 'whatsapp_send_mode')->value('value');
        $personalConnected = Setting::where('key', 'whatsapp_personal_connected')->value('value');
        return $sendMode === 'personal_whatsapp' || $personalConnected === '1';
    }

    public static function isModuleEnabled(string $settingKey): bool
    {
        if (! self::isEnabled()) {
            return false;
        }
        $val = Setting::where('key', $settingKey)->value('value');
        return $val === null || $val === '1';
    }

    public const DAILY_LIMIT = 100;

    public static function getDailyUsage(int $actorUserId = 1): array
    {
        $date = date('Y-m-d');
        $key = "personal_wa_daily_{$date}";
        $sent = (int) (Setting::where('key', $key)->value('value') ?? 0);
        $limit = self::DAILY_LIMIT;
        $remaining = max(0, $limit - $sent);
        $percent = $limit > 0 ? min(100, round(($sent / $limit) * 100, 1)) : 0;

        return [
            'sent' => $sent,
            'limit' => $limit,
            'remaining' => $remaining,
            'percent' => $percent,
            'limit_reached' => $sent >= $limit,
            'resets_at' => now()->addDay()->startOfDay()->format('d M Y, h:i a'),
        ];
    }

    public static function logoutPersonalOnLimit(int $actorUserId = 1): void
    {
        Setting::updateOrCreate(['key' => 'whatsapp_personal_connected'], ['value' => '0']);
        Setting::updateOrCreate(['key' => 'whatsapp_send_mode'], ['value' => 'business_api']);
    }

    public static function sendDocument(string $rawPhone, string $caption, string $mediaUrl, string $fileName = 'document.pdf', int $actorUserId = 1): bool
    {
        try {
            if (! self::isEnabled()) {
                return false;
            }

            $date = date('Y-m-d');
            $usageKey = "personal_wa_daily_{$date}";
            $sentToday = (int) (Setting::where('key', $usageKey)->value('value') ?? 0);
            if ($sentToday >= self::DAILY_LIMIT) {
                self::logoutPersonalOnLimit($actorUserId);
                $digits = preg_replace('/\D+/', '', $rawPhone);
                if (strlen($digits) === 10) {
                    $digits = '91' . $digits;
                }
                if ($digits !== '') {
                    return self::sendViaMetaBusinessApi($digits, $caption, $mediaUrl, $fileName);
                }
                Log::info('PersonalWhatsApp daily limit (100) reached; logged out Personal WhatsApp.', ['actor_user_id' => $actorUserId]);
                return false;
            }
            $digits = preg_replace('/\D+/', '', $rawPhone);
            if ($digits === '') {
                return false;
            }
            if (strlen($digits) === 10) {
                $digits = '91' . $digits;
            }

            $sessionId = self::sessionId($actorUserId);
            $result = app(WhatsappSessionService::class)->sendDocument($sessionId, $digits, $caption, $mediaUrl, $fileName);

            if (!empty($result['status']) || !empty($result['success'])) {
                Setting::updateOrCreate(['key' => $usageKey], ['value' => (string) ($sentToday + 1)]);
                return true;
            } else {
                Log::warning('PersonalWhatsappService::sendDocument failed; falling back to a text message with the document link.', [
                    'session_id' => $sessionId,
                    'message' => $result['message'] ?? null,
                ]);
                return self::sendText($rawPhone, $caption . "\n\nDocument: " . $mediaUrl, $actorUserId);
            }
            return false;
        } catch (\Throwable $e) {
            Log::warning('PersonalWhatsappService::sendDocument failed: ' . $e->getMessage());
            return false;
        }
    }

    public static function sendText(string $rawPhone, string $message, int $actorUserId = 1): bool
    {
        try {
            if (! self::isEnabled()) {
                return false;
            }

            $usageKey = 'personal_wa_daily_' . date('Y-m-d');
            $currentCount = (int) (Setting::where('key', $usageKey)->value('value') ?? 0);
            if ($currentCount >= self::DAILY_LIMIT) {
                self::logoutPersonalOnLimit($actorUserId);
                $digits = preg_replace('/\D+/', '', $rawPhone);
                if (strlen($digits) === 10) {
                    $digits = '91' . $digits;
                }
                if ($digits !== '') {
                    return self::sendViaMetaBusinessApi($digits, $message);
                }
                Log::warning("PersonalWhatsappService: Daily limit of " . self::DAILY_LIMIT . " messages reached. Logged out Personal WhatsApp.");
                return false;
            }
            $digits = preg_replace('/\D+/', '', $rawPhone);
            if ($digits === '') {
                return false;
            }
            if (strlen($digits) === 10) {
                $digits = '91' . $digits;
            }

            $sessionId = self::sessionId($actorUserId);
            $result = app(WhatsappSessionService::class)->sendMessage($sessionId, $digits, $message);
            if (!empty($result['status']) || !empty($result['success'])) {
                Setting::updateOrCreate(['key' => $usageKey], ['value' => (string) ($currentCount + 1)]);
                return true;
            } else {
                Log::warning('PersonalWhatsappService::sendText failed.', [
                    'session_id' => $sessionId,
                    'message' => $result['message'] ?? null,
                ]);
                return false;
            }
        } catch (\Throwable $e) {
            Log::warning('PersonalWhatsappService sendText failed: ' . $e->getMessage());
            return false;
        }
    }

    private static function sessionId(int $actorUserId): string
    {
        $userId = $actorUserId ?: (int) (auth()->id() ?: 0);
        return 'insurance_crm_' . ($userId ?: 'default');
    }

    protected static function sendViaMetaBusinessApi(string $toDigits, string $text, ?string $mediaUrl = null, ?string $fileName = null): bool
    {
        $token = Setting::where('key', 'whatsapp_access_token')->value('value');
        $phoneNumberId = Setting::where('key', 'whatsapp_phone_number_id')->value('value');
        if (empty($token) || empty($phoneNumberId)) {
            return false;
        }

        $payload = [
            'messaging_product' => 'whatsapp',
            'to' => $toDigits,
        ];

        if (!empty($mediaUrl)) {
            $payload['type'] = 'document';
            $payload['document'] = [
                'link' => $mediaUrl,
                'caption' => $text,
                'filename' => $fileName ?: 'document.pdf',
            ];
        } else {
            $payload['type'] = 'text';
            $payload['text'] = ['body' => $text];
        }

        $response = Http::withToken($token)
            ->timeout(15)
            ->post("https://graph.facebook.com/v19.0/{$phoneNumberId}/messages", $payload);

        if (!$response->successful()) {
            Log::warning('PersonalWhatsApp Meta fallback failed.', ['status' => $response->status(), 'response' => $response->json()]);
        }
        return $response->successful();
    }
}
