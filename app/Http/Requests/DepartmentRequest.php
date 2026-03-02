<?php
	namespace App\Http\Requests;

	use Illuminate\Foundation\Http\FormRequest;
	use Illuminate\Validation\Rule;

	class DepartmentRequest extends FormRequest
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
				'name' => ['required', Rule::unique('departments')->ignore($this->id)],
                'description' => ['max:200'],
			];
			
		}

		public function messages(): array
		{
			return [
				'name.required' => 'The department name is required',
				'name.unique' => 'This department name already exists',
				'description.max' => 'The description must not exceed 200 characters',
			];
		}
	}