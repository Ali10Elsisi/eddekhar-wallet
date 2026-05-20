<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('payroll_events', function (Blueprint $table) {
            $table->id();
            
            $table->string('external_event_id')
                ->unique();

            $table->enum('type', [
                'onboarding',
                'salary_run',
                'status_change'
            ]);

            $table->json('payload');

            $table->enum('status', [
                'processed',
                'failed'
            ])->default('processed');

            $table->timestamp('processed_at')
                ->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payroll_events');
    }
};
