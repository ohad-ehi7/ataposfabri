<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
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
			'subcategory_id' => ['required'],
			'barcode' => ['nullable', Rule::unique('products')->ignore($this->id)],
			'product_name' => ['required', Rule::unique('products')->ignore($this->id)],
			'product_description' => ['max:200'],
			'quantity' => ['required'],
			'avrg_cost' => ['required'],
			'alert_threshold' => ['nullable'],
			'profit_margin' => ['nullable'],
			'tax' => ['nullable'],
			'price' => ['required'],
			'currency_id' => ['required'],
			'date_expiration' => [
				'nullable',
				'date',
				'after:today' // "after" au lieu de "after_or_equal" pour exclure aujourd'hui
			],
		];
	}

	public function messages(): array
	{
		return [
			'subcategory_id.required' => 'The Subcategory is required',
			'barcode.unique' => 'barcode is already taken',
			'product_name.unique' => 'Name is already taken',
			'product_description.max' => 'The description must not exceed 200 characters',
			'quantity.required' => 'The quantity is required',
			'avrg_cost.required' => 'The average cost is required',
			'price.required' => 'The price is required',
			'date_expiration.after' => 'The expiration date must be after today',
			'date_expiration.date' => 'The expiration date must be a valid date',
			'date_expiration.nullable' => 'The expiration date is optional'

		];
	}
}
