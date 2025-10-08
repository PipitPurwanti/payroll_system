<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Overtime extends Model
{
    use HasFactory;

    protected $table = 'overtimedatas';

    // Define the fillable fields if necessary
    protected $fillable = [
        'employee_id',
        'employee_name',
        'project_description',
        'overtime_hours',
        'overtime_cost',
        'dated',
    ];

    public function employee()
    {
        return $this->belongsTo(EmployeeData::class, 'employee_id');
    }
}
