<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscription_renewal_payments', function (Blueprint $table) {
            $table->id();
            $table->string('razorpay_order_id')->unique();
            $table->string('razorpay_payment_id')->unique();
            $table->date('start_date');
            $table->date('end_date');
            $table->unsignedSmallInteger('cycles_charged');
            $table->decimal('base_amount', 12, 2);
            $table->decimal('tax_amount', 12, 2);
            $table->decimal('total_amount', 12, 2);
            $table->char('currency', 3);
            $table->date('paid_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscription_renewal_payments');
    }
};
