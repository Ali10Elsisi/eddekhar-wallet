<?php

namespace App\Services;

use App\Models\Wallet;
use Illuminate\Support\Str;
use App\Enums\WalletStatusEnum;

class WalletService
{
    public function getAll(array $filters)
    {
        return Wallet::query()

            ->with('employee')

            ->when(
                $filters['employee_id'] ?? null,
                function ($query, $employeeId) {

                    $query->where(
                        'employee_id',
                        $employeeId
                    );
                }
            )

            ->when(
                $filters['currency'] ?? null,
                function ($query, $currency) {

                    $query->where(
                        'currency',
                        $currency
                    );
                }
            )

            ->latest()

            ->paginate(
                $filters['per_page'] ?? 10
            );
    }

    public function store(array $data): Wallet
    {
        return Wallet::create([

            'uuid' => Str::uuid(),

            'employee_id' =>
                $data['employee_id'],

            'type' => $data['type'],

            'currency' => strtoupper(
                $data['currency']
            ),

            'balance' => 0,

            'held_balance' => 0,

            'status' => WalletStatusEnum::ACTIVE,
        ]);
    }
}