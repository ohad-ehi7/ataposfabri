<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SupplierRequest extends FormRequest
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
            'fullname' => ['required'],
            'phone' => [
                'required',
                Rule::unique('suppliers', 'phone')->ignore($this->supplierId),
            ],
            // 'email' => [
            // 	'required',
            // 	'email',
            // 	Rule::unique('suppliers', 'email')->ignore($this->supplierId)
            // ],
            'email' => [
                'nullable',          // 👈 email facultatif
                'email',
                Rule::unique('suppliers', 'email')->ignore($this->supplierId),
            ],

            'about' => ['max:300', 'nullable'],
            'address' => ['required', 'max:300'],
        ];
    }

    public function messages(): array
    {
        return [
            'fullname.required' => 'The supplier\'s fullname is required',
            'phone.required' => 'The phone number is required',
            'phone.unique' => 'This phone number already exists',
            'email.required' => 'The supplier\'s email address is required',
            'email.email' => 'Please enter a valid email address',
            'email.unique' => 'This email address this already exists',
            'about.max' => 'The about must not exceed 300 characters',
            'address.max' => 'The address must not exceed 200 characters',
        ];
    }
}
