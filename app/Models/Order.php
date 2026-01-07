<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;

    protected $table = 'orders';

    protected $fillable = [
        'user_id',
        'total_price',
        'service_fee',
        'handling_fee',
        'status',
        'payment_method',
        'va_number',
        'expired_at',
        'receiver_name',
        'phone',
        'address',
        'lat',
        'lng',
    ];

    protected $casts = [
        'expired_at' => 'datetime',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
