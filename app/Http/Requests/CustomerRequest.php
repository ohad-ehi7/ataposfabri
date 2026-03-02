<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class CustomerRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    
    public function rules(): array
    {
        return [
            // Champs requis
            'user_id' => ['required', 'exists:users,id'],
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'currency_id' => ['required', 'exists:currencies,id'], // Ajouter cette ligne
            'phone' => [
                'required',
                'digits_between:8,15',
                Rule::unique('customers')->ignore($this->id)
            ],
            'is_active' => ['required', 'in:0,1'],

            // Champs optionnels (nullable)
            'nif_cin' => [
                'nullable',
                'numeric',
                Rule::unique('customers')->ignore($this->id)
            ],
            'limit_sale' => ['nullable', 'numeric', 'min:0'],
            'address' => ['nullable', 'string', 'max:255'],
            'payment_type' => ['nullable', 'in:cash,cheque,virement'],
            'amount_paid' => ['nullable', 'numeric', 'min:0'],
            'balance' => ['nullable', 'numeric', 'min:0'],
            'payment_details' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'user_id.required' => 'The user ID is required.',
            'user_id.exists' => 'The selected user does not exist.',

            'first_name.required' => 'The first name of the customer is required.',
            'last_name.required' => 'The last name of the customer is required.',

            'phone.required' => 'The phone number of the customer is required.',
            'phone.unique' => 'The phone number entered is already registered.',
            'phone.digits_between' => 'The phone number must contain between 8 and 15 digits.',

            'nif_cin.unique' => 'The CIN or NIF entered is already registered.',
            'nif_cin.numeric' => 'The CIN or NIF must contain only numbers.',

            'is_active.required' => 'The status of the customer is required.',
            'is_active.in' => 'Invalid value for customer status.',

            'limit_sale.numeric' => 'The limit sale must be a valid number.',
            'limit_sale.min' => 'The limit sale cannot be negative.',

            'payment_type.in' => 'The payment type must be cash, cheque, or virement.',
            'amount_paid.numeric' => 'The amount paid must be a number.',
            'balance.numeric' => 'The balance must be a number.',

            'address.string' => 'The address must be a valid text.',
            'payment_details.string' => 'The payment details must be a valid text.',
            'currency_id.required' => 'La devise est requise.',
            'currency_id.exists' => 'La devise sélectionnée n\'existe pas.',
        ];
    }
}
