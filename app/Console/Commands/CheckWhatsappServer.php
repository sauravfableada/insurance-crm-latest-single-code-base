<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class CheckWhatsappServer extends Command
{
    protected $signature = 'whatsapp:check-server';
    protected $description = 'Check if the local WhatsApp Baileys session server is running on port 3004 or UNIX socket';

    public function handle(): int
    {
        $url = rtrim((string) config('services.whatsapp_session.url', 'http://127.0.0.1:3004'), '/');
        $socket = '/tmp/insurance_crm_wa_session.sock';

        $this->info("Checking WhatsApp session server at {$url} (socket: {$socket})...");

        try {
            $response = Http::timeout(5)->get("{$url}/health");
            if ($response->successful()) {
                $this->info('WhatsApp session server is UP: ' . $response->body());
                return self::SUCCESS;
            }
            $this->warn('WhatsApp session server responded with status ' . $response->status());
            return self::FAILURE;
        } catch (\Throwable $e) {
            $this->error('WhatsApp session server is NOT reachable: ' . $e->getMessage());
            return self::FAILURE;
        }
    }
}
