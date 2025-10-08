<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Absence extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id', // NIP
        'reason_for_absence',
        'absence_days',
        'absence_cost',
        'dated',
    ];

    public function employee()
    {
        return $this->belongsTo(EmployeeData::class, 'employee_id');
    }
}
