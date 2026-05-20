<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Wallet;
use App\Models\Employee;
use Illuminate\Support\Facades\Queue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Jobs\ProcessWithdrawalJob;

class WithdrawalTest extends TestCase
{
    /**
     * A basic feature test example.
     */

    use RefreshDatabase;

    public function test_example(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }


    public function test_can_create_withdrawal()
    {
        Queue::fake();

        $employee = Employee::factory()
            ->create();

        $wallet = Wallet::factory()
            ->create([
                'employee_id' =>
                    $employee->id,

                'balance' => 5000,
            ]);

        $response = $this->postJson(
            '/api/withdrawals',
            [

                'wallet_id' =>
                    $wallet->id,

                'amount' => 1000,

                'idempotency_key' =>
                    'withdraw-001',
            ]
        );

        $response
            ->assertOk();

        Queue::assertPushed(
            ProcessWithdrawalJob::class
        );
    }

    public function test_cannot_withdraw_more_than_balance()
    {
        $employee = Employee::factory()
            ->create();

        $wallet = Wallet::factory()
            ->create([
                'employee_id' =>
                    $employee->id,

                'balance' => 100,
            ]);

        $response = $this->postJson(
            '/api/withdrawals',
            [

                'wallet_id' =>
                    $wallet->id,

                'amount' => 1000,
            ]
        );

        $response
            ->assertStatus(422);
    }
}
