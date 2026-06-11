<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Student extends Model
{
    use HasFactory;

    protected $primaryKey = 'studentid'; // because you used custom PK

    protected $fillable = [
        'student_name',
        'student_email',
        'student_course',
        'session',
    ];

    public function internships()
    {
        return $this->hasMany(Internship::class, 'student_id');
    }
}
