<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Currency;

class ExpenseRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $rules = [
            'currency_id' => 'required|exists:currencies,id',
            'amount'      => 'required|numeric|min:0.01',
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'exchange_rate' => [
                'nullable',
                'numeric',
                'min:0.0001',
                function ($attribute, $value, $fail) {
                    $usd = Currency::where('currency_abbrv', 'USD')->first();
                    if ($this->currency_id == optional($usd)->id && empty($value)) {
                        $fail('Le taux de change est obligatoire pour les dépenses en USD.');
                    }
                },
            ],
        ];

        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $rules['id'] = 'required|exists:expenses,id';
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'amount.required'       => 'Le montant est requis.',
            'amount.numeric'        => 'Le montant doit être un nombre.',
            'amount.min'            => 'Le montant doit être supérieur à 0.',
            'name.required'        => 'Le nom de la dépense est requis.',
            'currency_id.required' => 'La devise est requise.',
            'currency_id.exists'   => 'La devise sélectionnée est invalide.',
            'exchange_rate.numeric' => 'Le taux de change doit être un nombre.',
            'exchange_rate.min'    => 'Le taux de change doit être supérieur à 0.',
        ];
    }

    /**
     * Préparation des données avant validation.
     */
    protected function prepareForValidation()
    {
        $htg = Currency::where('currency_abbrv', 'HTG')->first();
        if ($this->currency_id == optional($htg)->id) {
            $this->merge(['exchange_rate' => null]);
        }
    }
}