<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'user_id',
        'subtotal',
        'tax',
        'shipping',
        'discount',
        'total',
        'status',
        'payment_status',
        'payment_method',
        'shipping_address',
        'billing_address',
        'customer_email',
        'customer_phone',
        'notes',
        'shipped_at',
        'delivered_at',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'tax' => 'decimal:2',
        'shipping' => 'decimal:2',
        'discount' => 'decimal:2',
        'total' => 'decimal:2',
        'shipped_at' => 'datetime',
        'delivered_at' => 'datetime',
        'shipping_address' => 'array',
        'billing_address' => 'array',
    ];

    // Order status constants
    const STATUS_PENDING = 'pending';
    const STATUS_PROCESSING = 'processing';
    const STATUS_SHIPPED = 'shipped';
    const STATUS_DELIVERED = 'delivered';
    const STATUS_CANCELLED = 'cancelled';

    // Payment status constants
    const PAYMENT_PENDING = 'pending';
    const PAYMENT_PAID = 'paid';
    const PAYMENT_FAILED = 'failed';
    const PAYMENT_REFUNDED = 'refunded';

    /**
     * Get the user that owns the order.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the order items for the order.
     */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Check if order is pending.
     */
    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    /**
     * Check if order is completed.
     */
    public function isCompleted(): bool
    {
        return $this->status === self::STATUS_DELIVERED;
    }

    /**
     * Check if order is cancelled.
     */
    public function isCancelled(): bool
    {
        return $this->status === self::STATUS_CANCELLED;
    }

    /**
     * Check if payment is completed.
     */
    public function isPaid(): bool
    {
        return $this->payment_status === self::PAYMENT_PAID;
    }

    /**
     * Get formatted order number.
     */
    public function getFormattedOrderNumberAttribute(): string
    {
        return '#' . $this->order_number;
    }

    /**
     * Get formatted total amount.
     */
    public function getFormattedTotalAttribute(): string
    {
        return '$' . number_format($this->total, 2);
    }

    /**
     * Get formatted subtotal amount.
     */
    public function getFormattedSubtotalAttribute(): string
    {
        return '$' . number_format($this->subtotal, 2);
    }

    /**
     * Get formatted tax amount.
     */
    public function getFormattedTaxAttribute(): string
    {
        return '$' . number_format($this->tax, 2);
    }

    /**
     * Get formatted shipping amount.
     */
    public function getFormattedShippingAttribute(): string
    {
        return '$' . number_format($this->shipping, 2);
    }

    /**
     * Get formatted discount amount.
     */
    public function getFormattedDiscountAttribute(): string
    {
        return '$' . number_format($this->discount, 2);
    }

    /**
     * Get customer full name from shipping address.
     */
    public function getCustomerNameAttribute(): string
    {
        $address = $this->shipping_address;
        if (is_array($address)) {
            return trim(($address['first_name'] ?? '') . ' ' . ($address['last_name'] ?? ''));
        }
        return '';
    }

    /**
     * Get shipping address as string.
     */
    public function getShippingAddressStringAttribute(): string
    {
        $address = $this->shipping_address;
        if (is_array($address)) {
            return implode(', ', array_filter([
                $address['address'] ?? '',
                $address['city'] ?? '',
                $address['state'] ?? '',
                $address['zip_code'] ?? '',
                $address['country'] ?? ''
            ]));
        }
        return (string) $address;
    }

    /**
     * Get billing address as string.
     */
    public function getBillingAddressStringAttribute(): string
    {
        $address = $this->billing_address;
        if (is_array($address)) {
            return implode(', ', array_filter([
                $address['address'] ?? '',
                $address['city'] ?? '',
                $address['state'] ?? '',
                $address['zip_code'] ?? '',
                $address['country'] ?? ''
            ]));
        }
        return (string) $address;
    }
}