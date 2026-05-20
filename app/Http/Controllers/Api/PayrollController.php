<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\PayrollService;
use App\Http\Resources\PayrollResource;
use App\Http\Requests\PayrollSalaryRunRequest;

class PayrollController extends Controller
{
    //
    public function __construct(
    protected PayrollService $service
    ) {}

    public function salaryRun(
        PayrollSalaryRunRequest $request
    ) {

        $event = $this->service->salaryRun(
            $request->validated()
        );

        return new PayrollResource(
            $event
        );
    }

}
