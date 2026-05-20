<?php

namespace App\Services;

use App\Models\Employee;
use Illuminate\Support\Str;
use App\Enums\EmployeeStatusEnum;

class EmployeeService
{
    public function getAll(array $filters)
    {
        return Employee::query()

            ->withCount('wallets')

            ->when(
                $filters['search'] ?? null,
                function ($query, $search) {

                    $query->where(function ($q) use ($search) {

                        $q->where('name', 'like', "%{$search}%")
                          ->orWhere('email', 'like', "%{$search}%");
                    });
                }
            )

            ->when(
                $filters['status'] ?? null,
                function ($query, $status) {

                    $query->where('status', $status);
                }
            )

            ->latest()

            ->paginate(
                $filters['per_page'] ?? 10
            );
    }

    public function store(array $data): Employee
    {
        return Employee::create([

            'uuid' => Str::uuid(),

            'name' => $data['name'],

            'email' => $data['email'],

            'status' => $data['status']
                ?? EmployeeStatusEnum::ACTIVE,
        ]);
    }

    public function update(
        Employee $employee,
        array $data
    ): Employee {

        $employee->update($data);

        return $employee->refresh();
    }
}