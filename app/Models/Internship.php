<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Internship extends Model
{
    use HasFactory;
    protected $fillable = [
        'student_id',
        'company_id',
        'status_id',
        'expected_salary',
        'start_date',
        'end_date',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id', 'studentid');
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id', 'companyid');
    }

    public function status()
    {
        return $this->belongsTo(ApplicationStatus::class, 'status_id', 'statusid');
    }
}
