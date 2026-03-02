<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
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
		$userId = $this->input('id');
		return [

			'email' => ['required', Rule::unique('users')->ignore($this->id)],
			'status' => ['sometimes'],
			'password' => ['sometimes', 'required'],
			'role_id' => ['required'],
			'fname' => ['required', 'string'],
			'lname' => ['required', 'string'],
			'birthday' => [
				'required',
				'date',
				'before_or_equal:' . now()->subYears(18)->format('Y-m-d')
			],

			'ssn_id' => [
				'nullable',
				Rule::unique('employees', 'ssn_id')->ignore($userId, 'user_id')
			],
			'phone' => [
				'required',
				Rule::unique('employees', 'phone')->ignore($userId, 'user_id'),
				'max:13'
			],

			'address' => ['required'],
			'city' => ['nullable'],
			'state' => ['nullable'],
			'zip_code' => ['nullable', 'string', 'regex:/^HT\d{4}$/'],
			'department_id' => ['required', 'exists:departments,id'],

		];
	}

	public function messages(): array
	{
		return [
			'fname.required' => 'Firstname is required',
			'fname.string' => 'Firstname must not contain numbers',
			'lname.required' => 'Lastname is required',
			'lname.string' => 'Lastname must not contain numbers',
			'password.required' => 'The password field is required',
			'department_id.required' => 'The department is required',
			'birthday.required' => 'The birth date is required',
			'birthday.before_or_equal' => 'L\'utilisateur doit avoir au moins 18 ans',
			// 'ssn_id.required' => 'SSN/ID is required',
			'ssn_id.unique' => 'This SSN/ID already exist',
			'phone.required' => 'Phone number is required',
			'phone.unique' => 'This phone number already exist',
			'phone.max' => 'The phone number must not exceed 13 characters',
			'address.required' => 'The address is required',

			'zip_code.regex' => 'Le code postal doit être au format HT suivi de 4 chiffres (ex: HT6110)',
			'role_id.required' => 'The must have a role'
		];
	}
}
