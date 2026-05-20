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
        Schema::create('wallets', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')
                ->unique();

            $table->foreignId('employee_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->enum('type', [
                'salary',
                'savings'
            ]);

            $table->string('currency', 3);

            $table->decimal('balance', 18, 2)
                ->default(0);

            $table->decimal('held_balance', 18, 2)
                ->default(0);

            $table->enum('status', [
                'active',
                'frozen'
            ])->default('active');

            $table->index(['employee_id', 'type']);
            $table->index('currency');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wallets');
    }
};
