<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;


class TransferRequest extends FormRequest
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

            'source_wallet_id' => [

                'required',

                'exists:wallets,id',
            ],

            'destination_wallet_id' => [

                'required',

                'exists:wallets,id',

                'different:source_wallet_id',
            ],

            'amount' => [

                'required',

                'numeric',

                'gt:0',
            ],

        ];
    }
}
