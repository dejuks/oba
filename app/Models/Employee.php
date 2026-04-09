<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id', 'first_name', 'last_name', 'email', 'phone',
        'gender', 'position', 'department', 'hire_date', 'salary', 'photo', 'status'
    ];

    protected $casts = [
        'hire_date' => 'date',
        'salary' => 'decimal:2'
    ];

    // Generate employee ID automatically
    public static function boot()
    {
        parent::boot();
        
        static::creating(function ($employee) {
            if (!$employee->employee_id) {
                $year = date('Y');
                $lastEmployee = static::whereYear('created_at', $year)->orderBy('id', 'desc')->first();
                $number = $lastEmployee ? intval(substr($lastEmployee->employee_id, -4)) + 1 : 1;
                $employee->employee_id = 'OBA/' . $year . '/' . str_pad($number, 4, '0', STR_PAD_LEFT);
            }
        });
    }

    public function getFullNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }
}