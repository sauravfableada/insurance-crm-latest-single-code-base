<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('personal_whatsapp_settings')) {
            Schema::create('personal_whatsapp_settings', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->string('session_id')->unique();
                $table->string('phone_number')->nullable();
                $table->string('status')->default('disconnected');
                $table->boolean('is_active')->default(true);
                $table->timestamp('connected_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('personal_whatsapp_settings');
    }
};
