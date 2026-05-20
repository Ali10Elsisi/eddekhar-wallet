<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Employee;


class EmployeeTest extends TestCase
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


    public function test_can_create_employee()
    {
        $response = $this->postJson(
            '/api/employees',
            [

                'name' => 'Ali Elsisi',

                'email' => 'ali@test.com',

                'status' => 'active',
            ]
        );

        $response
            ->assertStatus(201);

        $this->assertDatabaseHas(
            'employees',
            [

                'email' => 'ali@test.com',
            ]
        );
    }

    public function test_can_get_employees()
    {
        Employee::factory()
            ->count(5)
            ->create();

        $response = $this->getJson(
            '/api/employees'
        );

        $response
            ->assertOk()
            ->assertJsonStructure([
                'data'
            ]);
    }

    public function test_can_filter_employees()
    {
        Employee::factory()
            ->active()
            ->create();

        Employee::factory()
            ->left()
            ->create();

        $response = $this->getJson(
            '/api/employees?status=active'
        );

        $response
            ->assertOk();
    }
}
