<?php

namespace App\Services;

use App\Models\WhatsappConfig;
use App\Models\WhatsappLog;
use App\Models\WhatsappMessageTemplate;
use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    private ?WhatsappConfig $config = null;

    private function httpClient(bool $verifySsl = true)
    {
        $client = Http::timeout(15)->withOptions([
            'proxy' => '',
            'curl' => [
                CURLOPT_PROXY => '',
            ],
        ]);

        if (!$verifySsl || app()->environment(['local', 'development'])) {
            $client = $client->withoutVerifying();
        }

        return $client;
    }

    private function normalizePhoneNumber(string $toNumber): string
    {
        $toNumber = preg_replace('/[^0-9]/', '', $toNumber);

        if (strlen($toNumber) === 10 && preg_match('/^[6-9]/', $toNumber)) {
            return '91' . $toNumber;
        }

        return $toNumber;
    }

    private function config(): ?WhatsappConfig
    {
        if ($this->config === null) {
            $this->config = WhatsappConfig::current() ?? new WhatsappConfig();
            $settingsMap = [
                'app_id' => 'whatsapp_app_id',
                'app_secret' => 'whatsapp_app_secret',
                'phone_number_id' => 'whatsapp_phone_number_id',
                'business_account_id' => 'whatsapp_business_account_id',
                'access_token' => 'whatsapp_access_token',
                'webhook_url' => 'whatsapp_webhook_url',
            ];
            foreach ($settingsMap as $field => $settingKey) {
                if (blank($this->config->{$field})) {
                    $this->config->{$field} = Setting::where('key', $settingKey)->value('value');
                }
            }
        }

        return $this->config;
    }

    public function isConfigured(): bool
    {
        $cfg = $this->config();

        return $cfg
            && filled($cfg->access_token)
            && filled($cfg->phone_number_id);
    }

    public function sendTemplate(
        string $toNumber,
        string $templateName,
        array $variables = [],
        ?string $module = null,
        ?int $moduleId = null,
        ?string $mediaUrl = null
    ): bool {
        if (!$this->isConfigured()) {
            Log::warning('WhatsApp: not configured, skipping send.', [
                'template' => $templateName,
                'module' => $module,
                'module_id' => $moduleId,
            ]);

            return false;
        }

        $cfg = $this->config();
        $toNumber = $this->normalizePhoneNumber($toNumber);

        if (empty($toNumber)) {
            Log::warning('WhatsApp: empty phone number, skipping.', [
                'template' => $templateName,
                'module' => $module,
                'module_id' => $moduleId,
            ]);

            return false;
        }

        $template = WhatsappMessageTemplate::where('name', $templateName)->first();
        $components = [];
        if (!empty($variables)) {
            $params = array_map(fn($value) => ['type' => 'text', 'text' => (string) $value], $variables);
            $components[] = ['type' => 'body', 'parameters' => $params];
        }

        $headerComponent = collect($template?->components_json ?? [])
            ->first(fn ($component) => strtoupper((string) ($component['type'] ?? '')) === 'HEADER');
        if ($mediaUrl && is_array($headerComponent) && strtoupper((string) ($headerComponent['format'] ?? '')) === 'DOCUMENT') {
            $components[] = [
                'type' => 'header',
                'parameters' => [[
                    'type' => 'document',
                    'document' => ['link' => $mediaUrl],
                ]],
            ];
        }

        $language = $template?->language ?: 'en';

        $payload = [
            'messaging_product' => 'whatsapp',
            'to' => $toNumber,
            'type' => 'template',
            'template' => [
                'name' => $templateName,
                'language' => ['code' => $language],
            ],
        ];

        if (!empty($components)) {
            $payload['template']['components'] = $components;
        }

        $log = WhatsappLog::create([
            'to_number' => $toNumber,
            'template_name' => $templateName,
            'module' => $module,
            'module_id' => $moduleId,
            'variables' => $variables,
            'status' => 'pending',
            'sent_by' => auth()->id(),
        ]);

        Log::info('WhatsApp dispatch started', [
            'template' => $templateName,
            'module' => $module,
            'module_id' => $moduleId,
            'to' => $toNumber,
            'variables_count' => count($variables),
            'variables' => $variables,
            'language' => $language,
            'log_id' => $log->id,
        ]);

        $bodyComponent = collect($template?->components_json ?? [])
            ->first(fn ($component) => strtoupper((string) ($component['type'] ?? '')) === 'BODY');
        $bodyText = is_array($bodyComponent) ? ($bodyComponent['text'] ?? null) : null;
        if (is_string($bodyText)) {
            preg_match_all('/\{\{\s*(\d+)\s*\}\}/', $bodyText, $matches);
            $expectedParameters = empty($matches[1]) ? 0 : max(array_map('intval', $matches[1]));
            if (count($variables) !== $expectedParameters) {
                $error = "Template '{$templateName}' expects {$expectedParameters} body parameter(s); " . count($variables) . ' were provided.';
                $log->update(['status' => 'failed', 'error_message' => $error]);
                Log::warning('WhatsApp template parameter count mismatch', [
                    'template' => $templateName,
                    'module' => $module,
                    'expected_parameters' => $expectedParameters,
                    'provided_parameters' => count($variables),
                    'log_id' => $log->id,
                ]);

                return false;
            }
        }

        try {
            $response = $this->httpClient()
                ->withToken($cfg->access_token)
                ->post("https://graph.facebook.com/v19.0/{$cfg->phone_number_id}/messages", $payload);

            $body = $response->json();

            if ($response->successful() && isset($body['messages'][0]['id'])) {
                $log->update([
                    'status' => 'sent',
                    'meta_message_id' => $body['messages'][0]['id'],
                ]);

                Log::info('WhatsApp dispatch succeeded', [
                    'template' => $templateName,
                    'module' => $module,
                    'module_id' => $moduleId,
                    'to' => $toNumber,
                    'meta_message_id' => $body['messages'][0]['id'],
                    'log_id' => $log->id,
                ]);

                return true;
            }

            $log->update([
                'status' => 'failed',
                'error_message' => json_encode($body),
            ]);

            Log::error('WhatsApp send failed', [
                'response' => $body,
                'template' => $templateName,
                'module' => $module,
                'module_id' => $moduleId,
                'to' => $toNumber,
                'log_id' => $log->id,
            ]);

            return false;
        } catch (\Throwable $e) {
            $isSslError = str_contains(strtolower($e->getMessage()), 'ssl certificate');

            if ($isSslError) {
                try {
                    $response = $this->httpClient(false)
                        ->withToken($cfg->access_token)
                        ->post("https://graph.facebook.com/v19.0/{$cfg->phone_number_id}/messages", $payload);

                    $body = $response->json();

                    if ($response->successful() && isset($body['messages'][0]['id'])) {
                        $log->update([
                            'status' => 'sent',
                            'meta_message_id' => $body['messages'][0]['id'],
                            'error_message' => null,
                        ]);

                        Log::info('WhatsApp dispatch succeeded after SSL retry', [
                            'template' => $templateName,
                            'module' => $module,
                            'module_id' => $moduleId,
                            'to' => $toNumber,
                            'meta_message_id' => $body['messages'][0]['id'],
                            'log_id' => $log->id,
                        ]);

                        return true;
                    }

                    $log->update([
                        'status' => 'failed',
                        'error_message' => json_encode($body),
                    ]);

                    Log::error('WhatsApp send failed after SSL retry', [
                        'response' => $body,
                        'template' => $templateName,
                        'module' => $module,
                        'module_id' => $moduleId,
                        'to' => $toNumber,
                        'log_id' => $log->id,
                    ]);

                    return false;
                } catch (\Throwable $retryException) {
                    $e = $retryException;
                }
            }

            $log->update([
                'status' => 'failed',
                'error_message' => $e->getMessage(),
            ]);

            Log::error('WhatsApp exception', [
                'error' => $e->getMessage(),
                'template' => $templateName,
                'module' => $module,
                'module_id' => $moduleId,
                'to' => $toNumber,
                'log_id' => $log->id,
            ]);

            return false;
        }
    }

    public function sendForModule(
        string $module,
        string $toNumber,
        array $variables = [],
        ?int $moduleId = null,
        ?string $mediaUrl = null
    ): bool {
        $module = trim($module);

        Log::info('WhatsApp module send requested', [
            'module' => $module,
            'module_id' => $moduleId,
            'to' => $toNumber,
            'variables_count' => count($variables),
        ]);

        $template = WhatsappMessageTemplate::query()
            ->whereRaw('LOWER(TRIM(use_for_module)) = ?', [strtolower($module)])
            ->where('is_active', true)
            ->whereRaw('UPPER(TRIM(status)) = ?', ['APPROVED'])
            ->first();

        if (!$template) {
            Log::warning('WhatsApp: no active approved template mapped for module.', [
                'module' => $module,
                'module_id' => $moduleId,
                'to' => $toNumber,
            ]);

            return false;
        }

        Log::info('WhatsApp module mapped to template', [
            'module' => $module,
            'module_id' => $moduleId,
            'template' => $template->name,
            'template_status' => $template->status,
            'template_active' => $template->is_active,
            'to' => $toNumber,
        ]);

        $sent = $this->sendTemplate($toNumber, $template->name, $variables, $module, $moduleId, $mediaUrl);

        $recipientDigits = $this->normalizePhoneNumber($toNumber);
        $notifiedAdminPhones = [];
        foreach (ModuleNotificationService::adminRecipients() as $admin) {
            $adminPhone = (string) ($admin->whatsapp ?: ($admin->phone ?? $admin->mobile ?? $admin->contact_no ?? ''));
            $adminDigits = $this->normalizePhoneNumber($adminPhone);
            if ($adminDigits === '' || $adminDigits === $recipientDigits || isset($notifiedAdminPhones[$adminDigits])) {
                continue;
            }
            $notifiedAdminPhones[$adminDigits] = true;
            $this->sendTemplate($adminPhone, $template->name, $variables, $module, $moduleId, $mediaUrl);
        }

        return $sent;
    }
}
