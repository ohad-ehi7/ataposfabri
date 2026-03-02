<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shift extends Model
{
	use HasFactory;

	protected $fillable = ['shift_name', 'start_at', 'end_at'];

	// Shift has many schedules
	public function schedule()
	{
		return $this->hasMany(Schedule::class);
	}
	public function payroll()
	{
		return $this->hasMany(Payroll::class);
	}
	// app/Models/Shift.php
	public function getFormattedHoursAttribute()
	{
		return date('H:i', strtotime($this->start_at)) . ' - ' . date('H:i', strtotime($this->end_at));
	}
}
