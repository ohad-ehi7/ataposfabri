<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payroll extends Model
{
    use HasFactory;
    protected $fillable = [
        'payroll_code',
        'employee_id',
        'shift_id',
        'setting_id',
        'month',
        'year',
        'gross_salary',
        'bonus',
        'payment_date',
        'hours',
        'overtime',
        'status',
        'overtime_rate', 
        'overtime_amount', // Ajout pour le montant total des heures supplémentaires
        'loan_deduction', // Ajout du nouveau champ
    ];
    /**
     * Un payroll appartient à un employé
     */
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Un payroll peut être lié à un shift
     */
    public function shift()
    {
        return $this->belongsTo(Shift::class);
    }
    public function setting()
    {
        return $this->belongsTo(Setting::class);
    }
}
