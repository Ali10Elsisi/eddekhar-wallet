<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Withdrawal;
use App\Services\WithdrawalService;
use App\Http\Requests\WithdrawalRequest;
use App\Http\Resources\WithdrawalResource;


class WithdrawalController extends Controller
{
    //

    public function __construct(
    protected WithdrawalService $service
    ) {}

    public function store(
        WithdrawalRequest $request
    ) {

        $withdrawal = $this->service->create(
            $request->validated()
        );

        return new WithdrawalResource(
            $withdrawal
        );
    }

    public function show(
        Withdrawal $withdrawal
    ) {

        return new WithdrawalResource(
            $withdrawal
        );
    }
}
