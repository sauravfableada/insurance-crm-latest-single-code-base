<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('policies') && !Schema::hasColumn('policies', 'imd_company_id')) {
            Schema::table('policies', function (Blueprint $table) {
                $table->unsignedBigInteger('imd_company_id')->nullable()->after('company_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('policies') && Schema::hasColumn('policies', 'imd_company_id')) {
            Schema::table('policies', function (Blueprint $table) {
                $table->dropColumn('imd_company_id');
            });
        }
    }
};
