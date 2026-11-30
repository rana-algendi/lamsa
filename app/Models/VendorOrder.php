<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VendorOrder extends Model
{
    protected $fillable = [
        'order_id',
        'vendor_id',
        'status',
        'subtotal',
        'commission_total',
    ];


    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'commission_total' => 'decimal:2',
        ];
    }



    public function order()
    {
        return $this->belongsTo(Order::class);
    }
    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
