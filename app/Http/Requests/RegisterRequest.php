<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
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
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'unique:users,email',
            ],

            'password' => [
                'required',
                'min:8',
                'confirmed',
            ],

            'transaction_pin' => [
                'required',
                'digits:4',
            ],

            'transaction_pin_confirmation' => [
                'required',
                'same:transaction_pin',
            ],
        ];
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [
            'transaction_pin.required' =>
                'Transaction PIN is required.',

            'transaction_pin.digits' =>
                'Transaction PIN must be exactly 4 digits.',

            'transaction_pin_confirmation.same' =>
                'Transaction PIN confirmation does not match.',
        ];
    }
}
