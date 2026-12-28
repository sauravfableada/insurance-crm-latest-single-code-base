<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class PersonalWhatsappUsageSeeder extends Seeder
{
    /**
     * Seed today's Personal WhatsApp daily usage to 95 messages for testing the 100/day limit.
     */
    public function run(): void
    {
        $date = date('Y-m-d');
        Setting::updateOrCreate(
            ['key' => "personal_wa_daily_{$date}"],
            ['value' => '95']
        );

        $this->command?->info('Personal WhatsApp daily usage set to 95/100 for today (' . $date . ').');
    }
}
