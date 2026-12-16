<?php

namespace App\Models;

use App\Support\GoogleShoppingFeed;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'user_id',
        'status',
        'payment_method',
        'billing_first_name',
        'billing_last_name',
        'billing_email',
        'billing_phone',
        'billing_company',
        'billing_country',
        'billing_address_1',
        'billing_address_2',
        'billing_postcode',
        'billing_city',
        'billing_state',
        'customer_note',
        'subtotal',
        'shipping_total',
        'total',
        'currency',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'shipping_total' => 'decimal:2',
            'total' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $order): void {
            $order->order_number ??= static::generateOrderNumber();
        });
    }

    public static function generateOrderNumber(): string
    {
        do {
            $number = 'ORD-'.now()->format('Ymd').'-'.Str::upper(Str::random(6));
        } while (static::where('order_number', $number)->exists());

        return $number;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Transport of prefabricated and mobile homes is quoted per order, so
     * shipping_total stays at zero until the quote is accepted by email.
     */
    public function requiresShippingQuote(): bool
    {
        return $this->items->contains(
            fn (OrderItem $item): bool => $item->product !== null && GoogleShoppingFeed::requiresShippingQuote($item->product)
        );
    }

    public function billingName(): string
    {
        return trim("{$this->billing_first_name} {$this->billing_last_name}");
    }

    /**
     * Private directory (local disk, never web-accessible) holding the
     * bank transfer receipts uploaded by the customer for this order.
     */
    public function paymentReceiptDirectory(): string
    {
        return 'payment-receipts/'.$this->order_number;
    }

    public function hasPaymentReceipt(): bool
    {
        return Storage::disk('local')->files($this->paymentReceiptDirectory()) !== [];
    }
}
