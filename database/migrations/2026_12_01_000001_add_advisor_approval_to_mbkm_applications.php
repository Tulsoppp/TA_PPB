<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mbkm_applications', function (Blueprint $table) {
            $table->foreignId('advisor_approved_by')->nullable()->after('converted_courses')->constrained('users')->nullOnDelete();
            $table->dateTime('advisor_approved_at')->nullable()->after('advisor_approved_by');
            $table->text('advisor_note')->nullable()->after('advisor_approved_at');
        });
    }

    public function down(): void
    {
        Schema::table('mbkm_applications', function (Blueprint $table) {
            $table->dropConstrainedForeignId('advisor_approved_by');
            $table->dropColumn(['advisor_approved_at', 'advisor_note']);
        });
    }
};
