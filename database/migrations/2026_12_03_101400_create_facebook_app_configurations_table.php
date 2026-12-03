<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('facebook_app_configurations')) {
            Schema::create('facebook_app_configurations', function (Blueprint $table) {
                $table->id();
                $table->string('app_id')->nullable();
                $table->string('app_secret')->nullable();
                $table->string('phone_number_id')->nullable();
                $table->string('business_account_id')->nullable();
                $table->text('access_token')->nullable();
                $table->string('verify_token')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('facebook_app_configurations');
    }
};
