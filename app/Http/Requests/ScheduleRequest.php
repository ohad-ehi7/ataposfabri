<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ScheduleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'employee_id' => ['required'],
            'shift_days' => ['required', 'array'],
            'shift_days.*' => ['in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday'],
            'shift_id' => ['required'],
            'user_id' => ['required', 'exists:users,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'employee_id.required' => 'Please select an employee before setting a schedule',
            'shift_days.required' => 'Please select at least one day',
            'shift_id.required' => 'Select a shift to proceed'
        ];
    }
}