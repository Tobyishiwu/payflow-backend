<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TransferRequest extends FormRequest
{
    /**
     * Determine if the user is authorized.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validation rules.
     */
    public function rules(): array
    {
        return [
            'receiver_account_number' => [
                'required',
                'string',
                'exists:accounts,account_number',
            ],

            'amount' => [
                'required',
                'numeric',
                'min:1',
            ],

            'description' => [
                'nullable',
                'string',
                'max:255',
            ],
        ];
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [
            'receiver_account_number.required' =>
                'Receiver account number is required.',

            'receiver_account_number.exists' =>
                'Receiver account does not exist.',

            'amount.required' =>
                'Transfer amount is required.',

            'amount.numeric' =>
                'Transfer amount must be a number.',

            'amount.min' =>
                'Minimum transfer amount is ₦1.',
        ];
    }
}
