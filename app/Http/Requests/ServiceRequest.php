<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Récupérer l'ID depuis l'input 'id' au lieu de la route
        $serviceId = $this->input('id');

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('services')->ignore($serviceId)
            ],
            'currency_id' => ['required', 'exists:currencies,id'],
            'price' => ['required', 'numeric', 'min:0'],
            'cost_price' => ['nullable', 'numeric', 'min:0'],
            'profit_margin' => ['nullable', 'numeric', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'The service name is required',
            'name.unique' => 'This service name already exists',
            'name.max' => 'The service name must not exceed 255 characters',
            'currency_id.required' => 'Please select a currency',
            'currency_id.exists' => 'The selected currency is invalid',
            'price.required' => 'The price is required',
            'price.numeric' => 'The price must be a number',
            'price.min' => 'The price must be at least 0',
            'cost_price.numeric' => 'The cost price must be a number',
            'cost_price.min' => 'The cost price must be at least 0',
            'profit_margin.numeric' => 'The profit margin must be a number',
            'profit_margin.min' => 'The profit margin must be at least 0',
        ];
    }
}