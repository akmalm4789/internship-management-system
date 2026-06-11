<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ordering extends Model
{
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customerid');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'productid');
    }
}
