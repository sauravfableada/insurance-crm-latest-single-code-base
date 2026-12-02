<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('policies')) {
            Schema::table('policies', function (Blueprint $table) {
                if (!Schema::hasColumn('policies', 'holder_id')) {
                    $table->unsignedBigInteger('holder_id')->nullable()->after('user_id');
                }
                if (!Schema::hasColumn('policies', 'payment_amount')) {
                    $table->decimal('payment_amount', 15, 2)->default(0)->after('premium_amount');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('policies')) {
            Schema::table('policies', function (Blueprint $table) {
                $cols = [];
                if (Schema::hasColumn('policies', 'holder_id')) {
                    $cols[] = 'holder_id';
                }
                if (Schema::hasColumn('policies', 'payment_amount')) {
                    $cols[] = 'payment_amount';
                }
                if (!empty($cols)) {
                    $table->dropColumn($cols);
                }
            });
        }
    }
};
