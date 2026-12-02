<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('insurance_policy_types')) {
        Schema::create('insurance_policy_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');

            // User tracking
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('modified_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();

            // Status (1 = active, 0 = inactive)
            $table->boolean('status')->default(1);

            // Timestamps
            $table->timestamps(); // created_at, updated_at
            $table->softDeletes(); // deleted_at
        });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('insurance_policy_types');
    }
};