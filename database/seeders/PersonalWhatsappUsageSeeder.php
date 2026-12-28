<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

class PersonalWhatsappUsageSeeder extends Seeder
{
    /**
     * Seed today's Personal WhatsApp daily usage to 95 messages for testing the 100/day limit.
     */
    public function run(): void
    {
        $date = date('Y-m-d');
        $expiresAt = now()->endOfDay()->addHour();

        $userIds = User::pluck('id')->all();
        if (empty($userIds)) {
            $userIds = [1];
        }

        foreach ($userIds as $userId) {
            Cache::put("personal_wa_daily_{$userId}_{$date}", 95, $expiresAt);
        }

        $this->command?->info('Personal WhatsApp daily usage set to 95/100 for today (' . $date . ').');
    }
}
