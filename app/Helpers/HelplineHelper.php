<?php

if (!function_exists('helpline_settings')) {
    function helpline_settings(?string $key = null, $default = null)
    {
        try {
            $settings = app(\App\Services\HelplineService::class)->getSettings();
        } catch (\Throwable $e) {
            $settings = config('helpline', []);
        }

        return $key === null ? $settings : data_get($settings, $key, $default);
    }
}
