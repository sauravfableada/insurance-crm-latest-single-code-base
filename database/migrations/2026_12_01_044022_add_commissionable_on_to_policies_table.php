<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('policies', function (Blueprint $table) {
            if (!Schema::hasColumn('policies', 'premium_own_damage')) {
                $table->decimal('premium_own_damage', 12, 2)->nullable()->after('premium_amount');
            }
            if (!Schema::hasColumn('policies', 'premium_liability')) {
                $table->decimal('premium_liability', 12, 2)->nullable()->after('premium_own_damage');
            }
            if (!Schema::hasColumn('policies', 'commissionable_on')) {
                $table->string('commissionable_on', 50)->nullable()->after('payment_amount');
            }
            if (!Schema::hasColumn('policies', 'commissionable_premium')) {
                $table->decimal('commissionable_premium', 12, 2)->nullable()->after('commissionable_on');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('policies', function (Blueprint $table) {
            if (Schema::hasColumn('policies', 'commissionable_premium')) {
                $table->dropColumn('commissionable_premium');
            }
            if (Schema::hasColumn('policies', 'commissionable_on')) {
                $table->dropColumn('commissionable_on');
            }
        });
    }
};
