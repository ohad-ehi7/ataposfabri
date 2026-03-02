<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ExchangeCurrencyRequest extends FormRequest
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
			'currency_id' => 'required|numeric',
			'exchange_rate_id' => 'required|numeric',
			'customer_fullname' => 'required',
			'type_exchange' => 'required|numeric',
			'exchange_amount' => 'required|numeric',
			'equivalent_amount' => 'required|numeric',
			'exchange_value' => 'required|numeric',
		];
	}
}
