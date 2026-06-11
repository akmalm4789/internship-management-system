<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $primaryKey = 'productid';

    public function orderings()
    {
        return $this->hasMany(Ordering::class, 'productid');
    }
}
    