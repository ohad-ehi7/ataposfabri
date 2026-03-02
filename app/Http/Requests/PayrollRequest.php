<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PayrollRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'employee_id' => 'required|exists:employees,id',
            'shift_id' => 'required|exists:shifts,id',
            'setting_id' => 'required|exists:settings,id',
            'month' => 'required|string|in:Janvier,Février,Mars,Avril,Mai,Juin,Juillet,Août,Septembre,Octobre,Novembre,Décembre',
            'year' => 'required|integer|min:2000|max:2100',
            'gross_salary' => 'required|numeric|min:0',
            'bonus' => 'nullable|numeric|min:0',
            'payment_date' => 'required|date',
            'hours' => 'required|integer|min:1',
            'overtime' => 'boolean',
            'status' => 'required|in:pending,approved,rejected',
            'overtime_rate' => 'nullable|integer|min:1',
            'overtime_amount' => 'nullable|numeric|min:0',
            'loan_deduction' => 'nullable|numeric|min:0', // Ajout de la validation
        ];
    }
}