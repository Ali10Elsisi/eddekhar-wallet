<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Wallet;
use App\Models\Employee;


class PayrollTest extends TestCase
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


    use RefreshDatabase;

    public function test_can_process_salary_run()
    {
        $employee = Employee::factory()
            ->create();

        Wallet::factory()
            ->create([

                'employee_id' =>
                    $employee->id,

                'type' => 'salary',

                'currency' => 'SAR',

                'balance' => 0,
            ]);

        $response = $this->postJson(
            '/api/payroll/salary-run',
            [

                'external_event_id' =>
                    'salary-run-001',

                'employee_id' =>
                    $employee->id,

                'amount' => 5000,

                'currency' => 'SAR',
            ]
        );

        $response
            ->assertOk();

        $this->assertDatabaseHas(
            'payroll_events',
            [

                'external_event_id' =>
                    'salary-run-001',
            ]
        );
    }

    public function test_salary_run_is_idempotent()
    {
        $employee = Employee::factory()
            ->create();

        Wallet::factory()
            ->create([

                'employee_id' =>
                    $employee->id,

                'type' => 'salary',

                'currency' => 'SAR',
            ]);

        $payload = [

            'external_event_id' =>
                'salary-run-unique',

            'employee_id' =>
                $employee->id,

            'amount' => 3000,

            'currency' => 'SAR',
        ];

        $this->postJson(
            '/api/payroll/salary-run',
            $payload
        );

        $this->postJson(
            '/api/payroll/salary-run',
            $payload
        );

        $this->assertDatabaseCount(
            'payroll_events',
            1
        );
    }
}
