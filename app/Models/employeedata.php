<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class EmployeeData extends Model
{
    use HasFactory, Notifiable;

    protected $table = 'employeedatas';

    protected $fillable = [
        'employee_id',
        'name',
        'studyLevel',
        'designation',
        'allowance',
        'employeeImage',
        'basicSalary',
    ];

    public function payrolls()
    {
        return $this->hasMany(PayrollData::class, 'employee_id');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($employee) {
            $employee->employee_id = self::generateEmployeeID();
        });
    }

    private static function generateEmployeeID()
    {
        $prefix = 'NIP-';
        $lastEmployee = self::orderBy('id', 'desc')->first();
        $number = $lastEmployee ? (int) substr($lastEmployee->employee_id, strlen($prefix)) + 1 : 1;

        return $prefix . str_pad($number, 4, '0', STR_PAD_LEFT);
    }

    public function overtimes()
{
    return $this->hasMany(Overtime::class, 'employee_id', 'id');
}

public function getTotalGrossSalaryAttribute()
{
    // Assuming you have fields for basic salary and allowances in your model
    return $this->basic_salary + $this->allowance + $this->bonus;
}

}
