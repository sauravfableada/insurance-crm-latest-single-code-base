<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('policies') && !Schema::hasColumn('policies', 'policy_mode')) {
            Schema::table('policies', function (Blueprint $table) {
                $table->string('policy_mode')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('policies') && Schema::hasColumn('policies', 'policy_mode')) {
            Schema::table('policies', function (Blueprint $table) {
                $table->dropColumn('policy_mode');
            });
        }
    }
};
