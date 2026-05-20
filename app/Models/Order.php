<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'customer_name',
        'customer_phone',
        'customer_email',
        'shipping_address',
        'shipping_city',
        'shipping_cost',
        'weight_total',
        'subtotal',
        'discount',
        'total_amount',
        'payment_method',
        'payment_status',
        'payment_proof',
        'midtrans_transaction_id',
        'midtrans_payment_type',
        'order_status',
        'status_timeline',
        'notes',
        'admin_notes',
    ];

    protected function casts(): array
    {
        return [
            'shipping_address' => 'array',
            'status_timeline' => 'array',
            'subtotal' => 'decimal:2',
            'discount' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'shipping_cost' => 'decimal:2',
        ];
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
