<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\EmployeeService;
use App\Http\Resources\EmployeeResource;
use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Models\Employee;

class EmployeeController extends Controller
{
        public function __construct(
        protected EmployeeService $employeeService
    ) {}

    public function index(Request $request)
    {
        $employees = $this->employeeService->getAll(
            $request->all()
        );

        return EmployeeResource::collection(
            $employees
        );
    }

    public function store(
        StoreEmployeeRequest $request
    ) {

        $employee = $this->employeeService->store(
            $request->validated()
        );

        return new EmployeeResource(
            $employee
        );
    }

    public function show(Employee $employee)
    {
        $employee->loadCount('wallets');

        return new EmployeeResource(
            $employee
        );
    }

    public function update(
        UpdateEmployeeRequest $request,
        Employee $employee
    ) {

        $employee = $this->employeeService->update(
            $employee,
            $request->validated()
        );

        return new EmployeeResource(
            $employee
        );
    }

}
