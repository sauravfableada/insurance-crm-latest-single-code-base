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
            if (!Schema::hasColumn('policies', 'company_commission_percentage')) {
                $table->decimal('company_commission_percentage', 8, 2)->nullable()->after('agent_commission');
            }
            if (!Schema::hasColumn('policies', 'company_commission_amount')) {
                $table->decimal('company_commission_amount', 15, 2)->nullable()->after('company_commission_percentage');
            }
            if (!Schema::hasColumn('policies', 'agent_commission_percentage')) {
                $table->decimal('agent_commission_percentage', 8, 2)->nullable()->after('company_commission_amount');
            }
            if (!Schema::hasColumn('policies', 'agent_commission_amount')) {
                $table->decimal('agent_commission_amount', 15, 2)->nullable()->after('agent_commission_percentage');
            }
            if (!Schema::hasColumn('policies', 'own_commission_percentage')) {
                $table->decimal('own_commission_percentage', 8, 2)->nullable()->after('agent_commission_amount');
            }
            if (!Schema::hasColumn('policies', 'own_commission_amount')) {
                $table->decimal('own_commission_amount', 15, 2)->nullable()->after('own_commission_percentage');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('policies', function (Blueprint $table) {
            $cols = [
                'company_commission_percentage',
                'company_commission_amount',
                'agent_commission_percentage',
                'agent_commission_amount',
                'own_commission_percentage',
                'own_commission_amount',
            ];
            foreach ($cols as $col) {
                if (Schema::hasColumn('policies', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
