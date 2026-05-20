<?php

namespace App\Services;

use Exception;
use App\Models\Wallet;
use App\Models\PayrollEvent;
use Illuminate\Support\Facades\DB;
use App\Enums\WalletTypeEnum;
use App\Enums\PayrollEventTypeEnum;
use App\Enums\PayrollEventStatusEnum;

class PayrollService
{
    public function salaryRun(
        array $data
    ): PayrollEvent {

        return DB::transaction(
            function () use ($data) {

            $existingEvent =
                PayrollEvent::query()

                ->where(
                    'external_event_id',
                    $data['external_event_id']
                )

                ->first();

            if ($existingEvent) {
                return $existingEvent;
            }

            $wallet = Wallet::query()

                ->where(
                    'employee_id',
                    $data['employee_id']
                )

                ->where(
                    'type',
                    WalletTypeEnum::SALARY
                )

                ->where(
                    'currency',
                    strtoupper(
                        $data['currency']
                    )
                )

                ->first();

            if (!$wallet) {

                throw new Exception(
                    'Salary wallet not found'
                );
            }

            app(TransactionService::class)
                ->credit(
                    $wallet,
                    $data['amount'],
                    'Payroll salary deposit'
                );

            return PayrollEvent::create([

                'external_event_id' =>
                    $data['external_event_id'],

                'type' =>
                    PayrollEventTypeEnum::SALARY_RUN,

                'payload' => $data,

                'status' =>
                    PayrollEventStatusEnum::PROCESSED,

                'processed_at' => now(),
            ]);
        });
    }
}