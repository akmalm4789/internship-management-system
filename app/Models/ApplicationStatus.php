<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ApplicationStatus extends Model
{
    use HasFactory;

    protected $primaryKey = 'statusid';

    protected $fillable = [
        'status_name',
    ];

    public function internships()
    {
        return $this->hasMany(Internship::class, 'status_id');
    }
}
