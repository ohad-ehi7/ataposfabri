<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PurchaseReturnRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
         return [
        'purchase_id' => 'required|exists:purchases,id',
        'supplier_id' => 'required|exists:suppliers,id',
        'product_id' => 'required|exists:products,id',
        'quantity' => 'required|numeric|min:1',
        'unit_cost' => 'required|numeric|min:0.01',
        'return_date' => 'required|date',
        'reason' => 'nullable|string|max:255',
        'status' => 'required|in:pending,approved,rejected',
        'payment_method' => 'required|in:cash,credit'
    ];
    }

    public function messages()
    {
        return [
            'product_id.required' => 'Le champ produit est obligatoire.',
            'supplier_id.required' => 'Le champ fournisseur est obligatoire.',
            'quantity.required' => 'Le champ quantité est obligatoire.',
            'unit_cost.required' => 'Le champ coût unitaire est obligatoire.',
            'return_date.required' => 'Le champ date de retour est obligatoire.',
            'status.required' => 'Le statut est obligatoire.',
            'payment_method.required' => 'La méthode de paiement est obligatoire.',
        ];
    }
}
