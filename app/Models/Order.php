<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;



class Order extends Model
{
    protected $fillable = [
        'user_id',
        'number',
        'shipping_name',
        'shipping_phone',
        'shipping_address',
        'shipping_city',
        'total',
        'status',
        'payment_status',
        'expires_at',
    ];


    protected function casts(): array
    {
        return [
            'total' => 'decimal:2',
            'expires_at' => 'datetime',
        ];
    }


    public function user()
    {
        return $this->belongsTo(User::class);

    }

    public function vendorOrders(): HasMany
    {
        return $this->hasMany(VendorOrder::class);
    }

    public function Items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    
}
