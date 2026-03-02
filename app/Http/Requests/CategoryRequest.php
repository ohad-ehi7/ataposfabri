<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', Rule::unique('categories')->ignore($this->id)],
            'description' => ['nullable', 'max:200'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'The category name is required',
            'name.unique' => 'This category name already exists',
            'description.max' => 'The description must not exceed 200 characters',
        ];
    }
}