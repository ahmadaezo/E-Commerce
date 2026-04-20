<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $guarded = [];

    // الطلب ينتمي لمستخدم
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // الطلب ينتمي لعنوان معين (مكان التوصيل)
    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class, 'order_id');
    }
}
