<?php

namespace App\Services;

use Illuminate\Cache\FileStore;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class HelplineService
{
    private static ?array $cachedSettings = null;

    public function getSettings(bool $fresh = false): array
    {
        if (!$fresh && self::$cachedSettings !== null) {
            return self::$cachedSettings;
        }

        $raw = $this->settingsFromAdminDatabase();
        if ($raw === null) {
            $raw = $this->settingsFromApi($fresh);
        }
        if ($raw === null && function_exists('tenant')) {
            $tenantHelpline = tenant('helpline');
            if (\is_array($tenantHelpline) && $tenantHelpline !== []) {
                $raw = $tenantHelpline;
            }
        }

        return self::$cachedSettings = $this->formatSettings($raw ?? []);
    }

    public function getAdminApiUrl(): string
    {
        $url = env('ADMIN_PRODUCTS_API_URL') ?: env('TENANT_API_URL');
        if (!empty($url)) {
            $cleaned = rtrim((string) $url, '/');
            $cleaned = preg_replace('#/tenant/?$#i', '', $cleaned) ?? $cleaned;
            if (!\in_array($cleaned, ['http://127.0.0.1:8000/api', 'http://localhost:8000/api'], true)) {
                return $cleaned;
            }
        }

        $host = request()->getHost();
        if ($host && !\in_array($host, ['localhost', '127.0.0.1', '::1'], true) && !str_ends_with($host, '.test')) {
            return 'https://admin-products.fableadtech.com/services/public/api';
        }

        return !empty($url) ? rtrim((string) $url, '/') : 'http://127.0.0.1:8000/api';
    }

    private function settingsFromAdminDatabase(): ?array
    {
        try {
            DB::connection('admin_erp')->getPdo();
            $settings = DB::connection('admin_erp')->table('settings')->pluck('value', 'key')->toArray();
            $keys = [
                'helpline_number',
                'whatsapp_support',
                'helpline_whatsapp',
                'support_email',
                'helpline_email',
                'monday_friday_timing',
                'saturday_timing',
                'sunday_timing',
                'helpline_active',
            ];

            foreach ($keys as $key) {
                if (\array_key_exists($key, $settings)) {
                    return $settings;
                }
            }
        } catch (\Throwable $e) {
            Log::debug('Helpline admin database lookup unavailable: '.$e->getMessage());
        }

        return null;
    }

    private function settingsFromApi(bool $fresh): ?array
    {
        $cacheKey = 'helpline_settings:'.md5($this->getAdminApiUrl());
        $backoffKey = $cacheKey.':backoff';
        $cacheRepo = null;

        try {
            $cachePath = storage_path('framework/cache/helpline');
            File::ensureDirectoryExists($cachePath, 0755);
            $cacheRepo = Cache::repository(new FileStore(app('files'), $cachePath));
            if (!$fresh && \is_array($cached = $cacheRepo->get($cacheKey)) && $cached !== []) {
                return $cached;
            }
        } catch (\Throwable $e) {
            Log::debug('Helpline cache unavailable: '.$e->getMessage());
        }

        if (!$fresh && $cacheRepo?->get($backoffKey)) {
            return null;
        }

        try {
            $response = Http::connectTimeout(2)->timeout(3)->acceptJson()->get($this->getAdminApiUrl().'/helpline');
            if ($response->successful()) {
                $body = $response->json();
                if (($body['success'] ?? false) === true && \is_array($body['data'] ?? null)) {
                    $cacheRepo?->put($cacheKey, $body['data'], 60);

                    return $body['data'];
                }
            }
            $cacheRepo?->put($backoffKey, true, 30);
        } catch (\Throwable $e) {
            $cacheRepo?->put($backoffKey, true, 30);
            Log::warning('Helpline API lookup failed: '.$e->getMessage());
        }

        return null;
    }

    private function formatSettings(array $raw): array
    {
        $base = config('helpline', []);
        $pick = static function (array $keys, string $fallback) use ($raw): string {
            foreach ($keys as $key) {
                if (\array_key_exists($key, $raw) && trim((string) $raw[$key]) !== '') {
                    return trim((string) $raw[$key]);
                }
            }

            return $fallback;
        };

        $phone = $pick(['helpline_number', 'phone'], (string) ($base['phone'] ?? '+91 9824734531'));
        $whatsapp = $pick(['whatsapp_support', 'helpline_whatsapp', 'whatsapp'], $phone);
        $email = $pick(['support_email', 'helpline_email', 'email'], (string) ($base['email'] ?? 'info@fableadtechnolabs.com'));
        $active = $raw['helpline_active'] ?? ($base['is_active'] ?? true);
        $isActive = !\in_array(strtolower(trim((string) $active)), ['0', 'false', 'inactive', 'off', 'no', ''], true)
            && $active !== false
            && $active !== 0;

        $monFri = $this->parseSchedule(
            $pick(['monday_friday_timing', 'mon_fri_timing'], (string) ($base['schedule']['mon_fri']['time_text'] ?? '10:00 AM – 6:00 PM')),
            'Monday – Friday',
            'Mon–Fri',
            $base['schedule']['mon_fri'] ?? []
        );
        $saturday = $this->parseSchedule(
            $pick(['saturday_timing'], (string) ($base['schedule']['saturday']['time_text'] ?? '10:00 AM – 1:00 PM')),
            'Saturday',
            'Sat',
            $base['schedule']['saturday'] ?? []
        );
        $sunday = $this->parseSchedule(
            $pick(['sunday_timing'], (string) ($base['schedule']['sunday']['time_text'] ?? 'Closed')),
            'Sunday',
            'Sun',
            $base['schedule']['sunday'] ?? []
        );

        return [
            'is_active' => $isActive,
            'helpline_active' => $isActive ? '1' : '0',
            'company_name' => trim((string) ($raw['company_name'] ?? $base['company_name'] ?? 'Fablead Developers Technolab')),
            'phone' => $phone,
            'phone_href' => $this->normalizePhone($phone, (string) ($base['phone_href'] ?? '+919824734531')),
            'whatsapp' => $this->normalizeWhatsapp($whatsapp, (string) ($base['whatsapp'] ?? '919824734531')),
            'whatsapp_display' => $whatsapp,
            'email' => $email,
            'timezone' => (string) ($base['timezone'] ?? 'Asia/Kolkata'),
            'timezone_label' => (string) ($base['timezone_label'] ?? 'IST'),
            'schedule' => [
                'mon_fri' => $monFri,
                'saturday' => $saturday,
                'sunday' => $sunday,
            ],
        ];
    }

    private function normalizePhone(string $phone, string $fallback): string
    {
        $digits = preg_replace('/\D+/', '', trim($phone));

        return $digits ? (str_starts_with(trim($phone), '+') ? '+' : '').$digits : $fallback;
    }

    private function normalizeWhatsapp(string $whatsapp, string $fallback): string
    {
        $digits = preg_replace('/\D+/', '', trim($whatsapp));
        if (!$digits) {
            return $fallback;
        }

        return \strlen($digits) === 10 ? '91'.$digits : $digits;
    }

    private function parseSchedule(string $text, string $label, string $shortLabel, array $fallback): array
    {
        $clean = trim((string) preg_replace('/\s+/', ' ', $text));
        $closed = preg_match('/^(closed|off|holiday|unavailable|n\/a|-|none)$/i', $clean) === 1;
        if ($closed) {
            return [
                'label' => (string) ($fallback['label'] ?? $label),
                'short_label' => (string) ($fallback['short_label'] ?? $shortLabel),
                'time_text' => $clean ?: 'Closed',
                'short_time' => $clean ?: 'Closed',
                'start_minutes' => null,
                'end_minutes' => null,
                'start_text' => null,
                'end_text' => null,
                'is_closed' => true,
            ];
        }

        $parts = preg_split('/\s*(?:–|—|-|\bto\b)\s*/iu', $clean, 2);
        $start = $this->parseTime($parts[0] ?? '');
        $end = $this->parseTime($parts[1] ?? '');
        if ($start && $end) {
            return [
                'label' => (string) ($fallback['label'] ?? $label),
                'short_label' => (string) ($fallback['short_label'] ?? $shortLabel),
                'time_text' => $clean,
                'short_time' => $start['short'].'–'.$end['short'],
                'start_minutes' => $start['minutes'],
                'end_minutes' => $end['minutes'],
                'start_text' => $start['display'],
                'end_text' => $end['display'],
                'is_closed' => false,
            ];
        }

        return [
            'label' => (string) ($fallback['label'] ?? $label),
            'short_label' => (string) ($fallback['short_label'] ?? $shortLabel),
            'time_text' => $clean,
            'short_time' => $clean,
            'start_minutes' => null,
            'end_minutes' => null,
            'start_text' => null,
            'end_text' => null,
            'is_closed' => false,
        ];
    }

    private function parseTime(string $token): ?array
    {
        if (!preg_match('/^(\d{1,2})(?::(\d{2}))?\s*(am|pm)?$/i', trim($token), $matches)) {
            return null;
        }

        $hour = (int) $matches[1];
        $minute = isset($matches[2]) ? (int) $matches[2] : 0;
        $meridiem = isset($matches[3]) ? strtoupper($matches[3]) : null;
        if ($minute > 59 || $meridiem && ($hour < 1 || $hour > 12) || !$meridiem && ($hour < 0 || $hour > 23)) {
            return null;
        }

        if ($meridiem) {
            if ($meridiem === 'AM') {
                $hour24 = $hour === 12 ? 0 : $hour;
            } else {
                $hour24 = $hour === 12 ? 12 : $hour + 12;
            }
        } else {
            $hour24 = $hour;
        }

        $hour12 = $hour24 % 12 ?: 12;
        $ampm = $hour24 >= 12 ? 'PM' : 'AM';

        return [
            'minutes' => ($hour24 * 60) + $minute,
            'display' => \sprintf('%d:%02d %s', $hour12, $minute, $ampm),
            'short' => $minute === 0 ? \sprintf('%d %s', $hour12, $ampm) : \sprintf('%d:%02d %s', $hour12, $minute, $ampm),
        ];
    }
}
