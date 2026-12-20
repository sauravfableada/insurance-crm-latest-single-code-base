<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('policies') && !Schema::hasColumn('policies', 'vehicle_make')) {
            Schema::table('policies', function (Blueprint $table) {
                $table->string('vehicle_make')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('policies') && Schema::hasColumn('policies', 'vehicle_make')) {
            Schema::table('policies', function (Blueprint $table) {
                $table->dropColumn('vehicle_make');
            });
        }
    }
};
