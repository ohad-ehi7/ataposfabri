<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaleReturnRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'sale_id' => 'required|exists:sales,id',
            'customer_id' => 'nullable|exists:customers,id', // CHANGÉ EN nullable
            'total_items' => 'required|integer|min:1',
            'tax' => 'required|numeric|min:0',
            'discount' => 'required|numeric|min:0',
            'subtotal' => 'required|numeric|min:0',
            'total' => 'required|numeric|min:0',
            'amount' => 'required|numeric|min:0',
            'status' => 'required|in:0,1,2',
            'return_reason' => 'required|string|max:255',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
        ];
    }

    public function messages()
    {
        return [
            'sale_id.required' => 'La vente associée est obligatoire.',
            'sale_id.exists' => 'La vente sélectionnée est invalide.',
            'customer_id.exists' => 'Le client sélectionné est invalide.',
            'total_items.required' => 'Le nombre total d\'articles est obligatoire.',
            'total_items.min' => 'Le nombre total d\'articles doit être au moins 1.',
            'tax.required' => 'La taxe est obligatoire.',
            'tax.min' => 'La taxe ne peut pas être négative.',
            'discount.required' => 'La remise est obligatoire.',
            'discount.min' => 'La remise ne peut pas être négative.',
            'subtotal.required' => 'Le sous-total est obligatoire.',
            'subtotal.min' => 'Le sous-total ne peut pas être négatif.',
            'total.required' => 'Le total est obligatoire.',
            'total.min' => 'Le total ne peut pas être négatif.',
            'amount.required' => 'Le montant reçu est obligatoire.',
            'amount.min' => 'Le montant reçu ne peut pas être négatif.',
            'status.required' => 'Le statut est obligatoire.',
            'status.in' => 'Le statut sélectionné est invalide.',
            'return_reason.required' => 'La raison du retour est obligatoire.',
            'return_reason.max' => 'La raison du retour ne doit pas dépasser 255 caractères.',
            'items.required' => 'Au moins un article doit être retourné.',
            'items.min' => 'Au moins un article doit être retourné.',
        ];
    }
}