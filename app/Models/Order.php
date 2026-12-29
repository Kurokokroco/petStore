<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $user_id
 * @property string $order_number
 * @property string $recipient_name
 * @property string $phone
 * @property string $shipping_address
 * @property string|null $notes
 * @property string $payment_method
 * @property string $payment_status
 * @property string $status
 * @property string $total_amount
 */
#[Fillable([
    'user_id',
    'order_number',
    'recipient_name',
    'phone',
    'shipping_address',
    'notes',
    'payment_method',
    'payment_status',
    'status',
    'total_amount',
])]
class Order extends Model
{
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'total_amount' => 'decimal:2',
        ];
    }
}
