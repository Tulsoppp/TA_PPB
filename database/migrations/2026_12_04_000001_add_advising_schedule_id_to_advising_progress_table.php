<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('advising_progress', function (Blueprint $table) {
            $table->foreignId('advising_schedule_id')
                ->nullable()
                ->after('advisor_id')
                ->constrained('advising_schedules')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('advising_progress', function (Blueprint $table) {
            $table->dropConstrainedForeignId('advising_schedule_id');
        });
    }
};
