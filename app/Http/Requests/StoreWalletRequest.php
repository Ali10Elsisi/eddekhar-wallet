<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;
use App\Enums\WalletTypeEnum;

class StoreWalletRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            //
            'employee_id' => [
                'required',
                'exists:employees,id',
            ],

            'type' => [
                'required',
                new Enum(WalletTypeEnum::class),
            ],

            'currency' => [
                'required',
                'string',
                'size:3',
            ],
        ];
    }
}
