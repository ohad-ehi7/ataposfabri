<?php

namespace App\Models;


use App\Models\Payroll;
use Illuminate\Foundation\Auth\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Department;

class Employee extends Model
{
	use HasFactory;

	protected $fillable = ['user_id', 'department_id',  'fname', 'lname', 'birthday', 'ssn_id', 'phone', 'address', 'city', 'state', 'zip_code'];

	public function user()
	{
		return $this->belongsTo(User::class);
	}
	public function payroll()
	{
		return $this->hasMany(Payroll::class);
	}
	public function getFullNameAttribute()
	{
		return trim($this->fname . ' ' . ($this->mname ?? ''));
	}
	public function department()
	{
		return $this->belongsTo(Department::class);
	}
}
