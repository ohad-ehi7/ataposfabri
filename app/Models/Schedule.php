<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasFactory;

    protected $fillable = ['user_id','employee_id', 'shift_id','shift_days'];

    // Convertir la chaîne en tableau quand on récupère shift_days
    public function getShiftDaysAttribute($value)
    {
        if (!$value) return [];
        return json_decode($value, true);
    }

    // Convertir le tableau en chaîne JSON quand on sauvegarde
    public function setShiftDaysAttribute($value)
    {
        $this->attributes['shift_days'] = json_encode($value);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function shift()
    {
        return $this->belongsTo(Shift::class);
    }
}