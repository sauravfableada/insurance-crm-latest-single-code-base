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
        if (Schema::hasTable('company_master') && !Schema::hasColumn('company_master', 'commission')) {
            Schema::table('company_master', function (Blueprint $table) {
                $table->decimal('commission', 8, 2)->nullable()->after('description');
            });
        }

        if (Schema::hasTable('policies') && !Schema::hasColumn('policies', 'agent_name')) {
            Schema::table('policies', function (Blueprint $table) {
                $table->string('agent_name')->nullable()->after('policy_number_no');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('company_master') && Schema::hasColumn('company_master', 'commission')) {
            Schema::table('company_master', function (Blueprint $table) {
                $table->dropColumn('commission');
            });
        }

        if (Schema::hasTable('policies') && Schema::hasColumn('policies', 'agent_name')) {
            Schema::table('policies', function (Blueprint $table) {
                $table->dropColumn('agent_name');
            });
        }
    }
};
