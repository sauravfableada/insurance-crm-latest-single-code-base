<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('plans')) {
            Schema::table('plans', function (Blueprint $table) {
                if (!Schema::hasColumn('plans', 'billing_anchor_day')) {
                    $table->unsignedTinyInteger('billing_anchor_day')->nullable()->after('duration');
                }
            });

            // Backfill from start_date or end_date
            try {
                DB::statement("UPDATE plans SET billing_anchor_day = DAY(start_date) WHERE start_date IS NOT NULL AND (billing_anchor_day IS NULL OR billing_anchor_day = 0)");
                DB::statement("UPDATE plans SET billing_anchor_day = DAY(end_date) WHERE end_date IS NOT NULL AND (billing_anchor_day IS NULL OR billing_anchor_day = 0)");
                DB::statement("UPDATE plans SET billing_anchor_day = 1 WHERE billing_anchor_day IS NULL OR billing_anchor_day = 0");
            } catch (\Throwable $e) {
                // Ignore backfill errors on SQLite / non-MySQL environments
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('plans') && Schema::hasColumn('plans', 'billing_anchor_day')) {
            Schema::table('plans', function (Blueprint $table) {
                $table->dropColumn('billing_anchor_day');
            });
        }
    }
};
