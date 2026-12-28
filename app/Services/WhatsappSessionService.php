<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class WhatsappSessionService
{
    protected string $baseUrl;
    protected string $secret;
    protected int $timeout;

    public function __construct()
    {
        $this->baseUrl = rtrim((string) config('services.whatsapp_session.url', 'http://127.0.0.1:3004'), '/');
        $this->secret = (string) config('services.whatsapp_session.secret', 'insurance_crm_wa_session_secret_2026');
        $this->timeout = (int) config('services.whatsapp_session.timeout', 15);
    }

    protected function client()
    {
        return Http::timeout($this->timeout)->withHeaders([
            'x-session-secret' => $this->secret,
            'Accept' => 'application/json',
        ]);
    }

    public function getStatus(string $sessionId): array
    {
        try {
            $res = $this->client()->get("{$this->baseUrl}/sessions/{$sessionId}/status");
            return $res->json() ?? ['status' => 'disconnected'];
        } catch (\Throwable $e) {
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }

    public function startSession(string $sessionId): array
    {
        try {
            $res = $this->client()->post("{$this->baseUrl}/sessions/{$sessionId}/start");
            return $res->json() ?? ['status' => 'error'];
        } catch (\Throwable $e) {
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }

    public function logout(string $sessionId): array
    {
        try {
            $res = $this->client()->post("{$this->baseUrl}/sessions/{$sessionId}/logout");
            return $res->json() ?? ['status' => 'disconnected'];
        } catch (\Throwable $e) {
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }

    public function sendMessage(string $sessionId, string $phone, string $message, ?string $mediaUrl = null, ?string $fileName = null): array
    {
        if ($mediaUrl) {
            return $this->sendDocument($sessionId, $phone, $message, $mediaUrl, $fileName);
        }

        try {
            $payload = [
                'phone' => $phone,
                'message' => $message,
            ];
            $res = $this->client()->post("{$this->baseUrl}/sessions/{$sessionId}/send-message", $payload);
            return $res->json() ?? ['status' => false];
        } catch (\Throwable $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    public function sendDocument(string $sessionId, string $phone, string $message, string $mediaUrl, ?string $fileName = null): array
    {
        try {
            $download = Http::timeout($this->timeout)->get($mediaUrl);
            if (!$download->successful() || $download->body() === '') {
                return ['status' => false, 'message' => 'The document URL could not be downloaded.'];
            }

            $res = $this->client()->post("{$this->baseUrl}/sessions/{$sessionId}/send-document", [
                'phone' => $phone,
                'caption' => $message,
                'fileName' => $fileName ?: 'document.pdf',
                'mimetype' => 'application/pdf',
                'media' => base64_encode($download->body()),
            ]);

            return $res->json() ?? ['status' => false, 'message' => 'The session server returned an invalid response.'];
        } catch (\Throwable $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }
}
