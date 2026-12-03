<?php

namespace App\Services;

use App\Models\PersonalWhatsAppSetting;
use App\Models\Setting;
use Illuminate\Support\Facades\Log;

class DocumentWhatsAppDispatcher
{
    public function __construct(
        protected WhatsappSessionService $sessionService
    ) {}

    public function dispatch(string $phone, string $message, ?string $mediaUrl = null, ?string $fileName = null): array
    {
        $cleanPhone = preg_replace('/\D+/', '', $phone);
        if (empty($cleanPhone)) {
            return ['status' => false, 'message' => 'Invalid phone number.'];
        }

        // 1. Prefer existing connected PersonalWhatsappService (used by staff notifications)
        if (class_exists(PersonalWhatsappService::class) && PersonalWhatsappService::isEnabled()) {
            if ($mediaUrl && method_exists(PersonalWhatsappService::class, 'sendDocument')) {
                PersonalWhatsappService::sendDocument($cleanPhone, $message, $mediaUrl, $fileName ?: 'document.pdf', (int) (auth()->id() ?: 1));
            } else {
                $fullMessage = $mediaUrl ? ($message . "\n\nDocument: " . $mediaUrl) : $message;
                PersonalWhatsappService::sendText($cleanPhone, $fullMessage, (int) (auth()->id() ?: 1));
            }
            return ['status' => true, 'message' => 'Dispatched via PersonalWhatsappService.'];
        }

        // 2. Fallback to PersonalWhatsAppSetting + WhatsappSessionService
        $personal = PersonalWhatsAppSetting::where('is_active', true)
            ->where('status', 'connected')
            ->latest('id')
            ->first();

        if ($personal) {
            return $this->sessionService->sendMessage(
                $personal->session_id,
                $cleanPhone,
                $message,
                $mediaUrl,
                $fileName
            );
        }

        // Fallback to WhatsApp Business API if configured
        try {
            if (class_exists(WhatsAppService::class)) {
                $waService = app(WhatsAppService::class);
                if (method_exists($waService, 'sendMessage')) {
                    return $waService->sendMessage($cleanPhone, $message, $mediaUrl);
                }
            }
        } catch (\Throwable $e) {
            Log::warning('WhatsApp Business API dispatch failed: ' . $e->getMessage());
        }

        return ['status' => false, 'message' => 'No active WhatsApp session or Business API configured.'];
    }

    public function isCustomerToggleEnabled(): bool
    {
        return (string) Setting::where('key', 'customer_whatsapp_message')->value('value') === '1';
    }

    public function isAdminToggleEnabled(): bool
    {
        return (string) Setting::where('key', 'admin_whatsapp_message')->value('value') === '1';
    }
}
