<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Ramsey\Uuid\Type\Integer;

class SettingRequest extends FormRequest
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
        'company_name' => 'required|string|max:255',
        'company_email' => 'required|email|max:255',
        'company_phone' => 'required|string|max:20',
        'company_address' => 'required|string',
        'company_description' => 'nullable|string',
		'station_number' => 'nullable|integer',
        'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'remove_logo' => 'nullable|boolean',
        'cashback_enabled' => 'nullable|boolean',
    ];
    }
}
