<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('policies') && !Schema::hasColumn('policies', 'business_type')) {
            Schema::table('policies', function (Blueprint $table) {
                $table->string('business_type')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('policies') && Schema::hasColumn('policies', 'business_type')) {
            Schema::table('policies', function (Blueprint $table) {
                $table->dropColumn('business_type');
            });
        }
    }
};
