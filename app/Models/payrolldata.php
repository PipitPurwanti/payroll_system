<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payrolldata extends Model
{
    use HasFactory;

    protected $table = 'payrolldatas';
    protected $fillable = [
        'year',
        'month',
        'employee_id',
        'basicSalary',
        'designation',
        'allowance',
        'overtime_cost',
        'absence_cost',
        'gross_salary', 
    ];

    public function employee()
    {
        return $this->belongsTo(EmployeeData::class, 'employee_id');
    }
}