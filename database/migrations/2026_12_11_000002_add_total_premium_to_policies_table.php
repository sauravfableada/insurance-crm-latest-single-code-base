<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('policies') && !Schema::hasColumn('policies', 'total_premium')) {
            Schema::table('policies', function (Blueprint $table) {
                $table->decimal('total_premium', 15, 2)->nullable()->after('premium');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('policies') && Schema::hasColumn('policies', 'total_premium')) {
            Schema::table('policies', function (Blueprint $table) {
                $table->dropColumn('total_premium');
            });
        }
    }
};
