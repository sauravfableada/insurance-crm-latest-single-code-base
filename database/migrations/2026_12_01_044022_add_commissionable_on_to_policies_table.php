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
            if (!Schema::hasColumn('policies', 'commissionable_on')) {
                $col = $table->string('commissionable_on', 50)->nullable();
                if (Schema::hasColumn('policies', 'payment_amount')) {
                    $col->after('payment_amount');
                }
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('policies', function (Blueprint $table) {
            if (Schema::hasColumn('policies', 'commissionable_on')) {
                $table->dropColumn('commissionable_on');
            }
        });
    }
};
