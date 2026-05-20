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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')
                ->unique();

            $table->foreignId('wallet_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->enum('type', [
                'credit',
                'debit',
                'transfer',
                'withdrawal',
                'refund',
                'bonus',
            ]);

            $table->enum('direction', [
                'in',
                'out'
            ]);

            $table->decimal('amount', 18, 2);

            $table->string('currency', 3);

            $table->decimal('balance_before', 18, 2);

            $table->decimal('balance_after', 18, 2);

            $table->string('reference_type')
                ->nullable();

            $table->unsignedBigInteger('reference_id')
                ->nullable();

            $table->string('idempotency_key')
                ->nullable()
                ->unique();

            $table->enum('status', [
                'pending',
                'completed',
                'failed'
            ])->default('completed');

            $table->text('description')
                ->nullable();

            $table->index([
                'reference_type',
                'reference_id'
            ]);

            $table->index('wallet_id');
            $table->index('type');
            $table->index('status');
            $table->index('created_at');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
