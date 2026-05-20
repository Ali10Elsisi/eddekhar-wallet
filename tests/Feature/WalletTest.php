<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Wallet;
use App\Models\Employee;

class WalletTest extends TestCase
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

        public function test_can_create_wallet()
    {
        $employee = Employee::factory()
            ->create();

        $response = $this->postJson(
            '/api/wallets',
            [

                'employee_id' =>
                    $employee->id,

                'type' => 'salary',

                'currency' => 'SAR',
            ]
        );

        $response
            ->assertStatus(201);

        $this->assertDatabaseHas(
            'wallets',
            [

                'employee_id' =>
                    $employee->id,
            ]
        );
    }

    public function test_can_credit_wallet()
    {
        $employee = Employee::factory()
            ->create();

        $wallet = Wallet::factory()
            ->create([
                'employee_id' =>
                    $employee->id
            ]);

        $response = $this->postJson(
            "/api/wallets/{$wallet->id}/credit",
            [

                'amount' => 500,
            ]
        );

        $response
            ->assertOk();

        $this->assertDatabaseHas(
            'wallets',
            [

                'id' => $wallet->id,

                'balance' => 1500,
            ]
        );
    }

    public function test_can_debit_wallet()
    {
        $employee = Employee::factory()
            ->create();

        $wallet = Wallet::factory()
            ->create([
                'employee_id' =>
                    $employee->id,

                'balance' => 2000,
            ]);

        $response = $this->postJson(
            "/api/wallets/{$wallet->id}/debit",
            [

                'amount' => 500,
            ]
        );

        $response
            ->assertOk();

        $this->assertDatabaseHas(
            'wallets',
            [

                'id' => $wallet->id,

                'balance' => 1500,
            ]
        );
    }


}
