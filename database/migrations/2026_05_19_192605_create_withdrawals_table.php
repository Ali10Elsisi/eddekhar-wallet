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
        Schema::create('withdrawals', function (Blueprint $table) {
            $table->id();
            
            $table->uuid('uuid')
                ->unique();

            $table->foreignId('wallet_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->decimal('amount', 18, 2);

            $table->string('currency', 3);

            $table->string('bank_reference')
                ->nullable();

            $table->enum('status', [
                'pending',
                'success',
                'failed'
            ])->default('pending');

            $table->string('idempotency_key')
                ->nullable()
                ->unique();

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
        Schema::dropIfExists('withdrawals');
    }
};
