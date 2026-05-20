<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\HealthController;
use App\Http\Controllers\Api\PayrollController;
use App\Http\Controllers\Api\WalletController;
use App\Http\Controllers\Api\EmployeeController;
use App\Http\Controllers\Api\WithdrawalController;
use App\Http\Controllers\Api\TransactionController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');





Route::apiResource(
    'employees',
    EmployeeController::class
);

Route::apiResource(
    'wallets',
    WalletController::class
);

Route::post(
    'wallets/{wallet}/credit',
    [TransactionController::class, 'credit']
);

Route::post(
    'wallets/{wallet}/debit',
    [TransactionController::class, 'debit']
);

Route::post(
    'wallets/transfer',
    [TransactionController::class, 'transfer']
);

Route::get(
    'wallets/{wallet}/transactions',
    [TransactionController::class, 'history']
);

Route::post(
    'withdrawals',
    [WithdrawalController::class, 'store']
);

Route::get(
    'withdrawals/{withdrawal}',
    [WithdrawalController::class, 'show']
);

Route::post(
    'payroll/salary-run',
    [PayrollController::class, 'salaryRun']
);

Route::get(
    'health',
    HealthController::class
);