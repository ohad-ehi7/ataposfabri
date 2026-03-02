<?php
	namespace App\Http\Requests;

	use Illuminate\Foundation\Http\FormRequest;

	class BackupRequest extends FormRequest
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
				'restoreFile' => [
					'required', 'file', 'mimes:sql,txt', 'max:2048' 
					// 'required', 'file', 'max:2048' 
				]
			];
		}

		public function messages(): array
		{
			return [
				'restoreFile.required' => 'The SQL file is required',
				'restoreFile.file' => 'The uploaded file is not valid',
				// 'restoreFile.mimetypes' => 'The file must be of type: text/plain',
				'restoreFile.mimes' => 'The file must have a .sql / .txt extension',
				'restoreFile.max' => 'The file size must not exceed 2048 kilobytes (2 MB)',
			];
		}
	}