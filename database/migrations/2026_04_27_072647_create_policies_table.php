<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('policies')) {
            Schema::create('policies', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->unsignedBigInteger('customer_id')->nullable();
                $table->unsignedBigInteger('policy_type_id')->nullable();
                $table->unsignedBigInteger('policy_sub_type_id')->nullable();
                $table->unsignedBigInteger('company_id')->nullable();
                $table->string('policy_number')->nullable();
                $table->date('start_date')->nullable();
                $table->date('end_date')->nullable();
                $table->decimal('premium_amount', 15, 2)->default(0);
                $table->decimal('sum_assured', 15, 2)->default(0);
                $table->string('status')->default('active');
                $table->string('policy_pdf')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('policies');
    }
};
