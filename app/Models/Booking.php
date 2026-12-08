<?php

namespace App\Models;

use App\BookingStatus;
use App\PaymentStatus;
use Database\Factories\BookingFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'booking_code',
    'user_id',
    'total_price',
    'payment_method',
    'payment_status',
    'booking_status',
    'payment_proof',
    'payment_notes',
    'paid_at',
    'notes',
])]
class Booking extends Model
{
    /** @use HasFactory<BookingFactory> */
    use HasFactory;

    /**
     * Available daily booking time slots.
     *
     * @var array<int, string>
     */
    public const array TIME_SLOTS = [
        '09:00',
        '11:00',
        '13:00',
        '15:00',
        '17:00',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'total_price' => 'integer',
            'payment_status' => PaymentStatus::class,
            'booking_status' => BookingStatus::class,
            'paid_at' => 'datetime',
        ];
    }

    /**
     * Get the customer who placed the booking.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the booked service items.
     */
    public function items(): HasMany
    {
        return $this->hasMany(BookingItem::class);
    }

    /**
     * Get the reviews associated with this booking.
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Format total price in Indonesian Rupiah.
     */
    public function formattedTotal(): string
    {
        return 'Rp '.number_format($this->total_price, 0, ',', '.');
    }

    /**
     * Get the public payment proof URL when uploaded.
     */
    public function paymentProofUrl(): ?string
    {
        return $this->payment_proof ? Storage::url($this->payment_proof) : null;
    }

    /**
     * Determine whether customer can upload or re-upload payment proof.
     */
    public function canUploadPaymentProof(): bool
    {
        return $this->booking_status !== BookingStatus::Cancelled
            && in_array($this->payment_status, [PaymentStatus::Unpaid, PaymentStatus::Rejected], true);
    }
}
