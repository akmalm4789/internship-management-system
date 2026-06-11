<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Company extends Model
{
    use HasFactory;

    protected $primaryKey = 'companyid';

    protected $fillable = [
        'company_name',
        'company_email',
        'company_address',
        'industry',
    ];

    public function internships()
    {
        return $this->hasMany(Internship::class, 'company_id');
    }
}
