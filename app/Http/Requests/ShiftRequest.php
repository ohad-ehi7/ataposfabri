<?php
	namespace App\Http\Requests;

	use Illuminate\Foundation\Http\FormRequest;
	use Illuminate\Validation\Rule;

	class ShiftRequest extends FormRequest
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
			'shift_name' => ['required', Rule::unique('shifts')->ignore($this->id), 'string'],
			'start_at' => ['required'],
			'end_at' => ['required']
			];
		}

		public function messages(): array
		{
			return [
				'shift_name.required' => 'The name of the shift cannot be empty',
				'shift_name.unique' => 'This shift name already exist',
				'start_at.required' => 'The start time for the shift cannot be empty',
				'end_at.required' => 'The end time for the shift cannot be empty',
			];
		}
	}