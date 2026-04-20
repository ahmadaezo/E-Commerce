<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $guarded = [];

    // القطعة تتبع لمنتج معين
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // القطعة تتبع لطلب معين
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
