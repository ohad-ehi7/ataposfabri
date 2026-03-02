<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PurchaseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'product_id' => [
                'required',
                'integer',
                'exists:products,id'
            ],
            'supplier_id' => [
                'required',
                'integer',
                'exists:suppliers,id'
            ],
            'currency_id' => [
                'required',
                'integer',
                'exists:currencies,id'
            ],
            'quantity' => [
                'required',
                'numeric',
                'min:1'
            ],
            'unit_cost' => [
                'required',
                'numeric',
                'min:0.01'
            ],
            'due_date' => [
                'required_if:type_purchase,2',
                'date',
                'after_or_equal:today'
            ],
            'type_purchase' => [
                'required',
                Rule::in([1, 2])
            ]
        ];
    }

    public function messages(): array
    {
        return [
            'currency_id.required' => 'La sélection d\'une devise est obligatoire',
            'currency_id.exists' => 'La devise sélectionnée est invalide',
            'product_id.required' => 'La sélection d\'un produit est obligatoire',
            'product_id.exists' => 'Le produit sélectionné est invalide',
            'supplier_id.required' => 'La sélection d\'un fournisseur est obligatoire',
            'supplier_id.exists' => 'Le fournisseur sélectionné est invalide',
            'quantity.required' => 'La quantité est obligatoire',
            'quantity.min' => 'La quantité doit être supérieure à zéro',
            'unit_cost.required' => 'Le coût unitaire est obligatoire',
            'unit_cost.min' => 'Le coût unitaire doit être supérieur à zéro',
            'due_date.required_if' => 'La date d\'échéance est obligatoire pour le crédit',
            'due_date.date' => 'Format de date invalide',
            'due_date.after_or_equal' => 'La date ne peut pas être dans le passé',
            'type_purchase.required' => 'Le statut de paiement est obligatoire',
            'type_purchase.in' => 'Statut invalide (1: Cash, 2: Credit)'
        ];
    }
}