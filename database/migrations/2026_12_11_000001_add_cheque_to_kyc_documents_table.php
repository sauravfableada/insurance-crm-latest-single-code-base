<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('kyc_documents')) {
            Schema::table('kyc_documents', function (Blueprint $table) {
                if (!Schema::hasColumn('kyc_documents', 'cheque')) {
                    $table->text('cheque')->nullable()->after('driving_licence');
                }
                if (!Schema::hasColumn('kyc_documents', 'other_documents')) {
                    $table->text('other_documents')->nullable()->after('cheque');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('kyc_documents')) {
            Schema::table('kyc_documents', function (Blueprint $table) {
                if (Schema::hasColumn('kyc_documents', 'other_documents')) {
                    $table->dropColumn('other_documents');
                }
                if (Schema::hasColumn('kyc_documents', 'cheque')) {
                    $table->dropColumn('cheque');
                }
            });
        }
    }
};
