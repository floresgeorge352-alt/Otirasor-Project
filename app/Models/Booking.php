<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    protected $fillable = [
        'user_id',
        'guest_name',
        'contact_number',
        'number_of_guests',
        'number_of_adults',
        'number_of_kids',
        'check_in',
        'check_out',
        'payment_method',
        'gcash_reference',
        'gcash_proof',
        'payment_status',
        'payment_rejection_reason',
        'accommodation_total',
        'facility_total',
        'entrance_adult_rate',
        'entrance_child_rate',
        'swimming_adult_rate',
        'swimming_child_rate',
        'pool_adults',
        'pool_kids',
        'status',
        'rejection_reason',
        'cancellation_requested_at',
        'cancellation_reason',
        'cancellation_status',
        'receipt_number',
        'receipt_generated_at',
        'promo_code',
        'discount_amount',
        'reward_points_used',
        'reward_discount',
        'refund_status',
        'refund_notes',
        'refund_request_reason',
        'refunded_at',
        'refund_reference',
        'refund_message',
        'refund_proof',
    ];

    protected $casts = [
        'cancellation_requested_at' => 'datetime',
        'receipt_generated_at' => 'datetime',
        'refunded_at' => 'datetime',
        'accommodation_total' => 'decimal:2',
        'facility_total' => 'decimal:2',
        'entrance_adult_rate' => 'decimal:2',
        'entrance_child_rate' => 'decimal:2',
        'swimming_adult_rate' => 'decimal:2',
        'swimming_child_rate' => 'decimal:2',
        'pool_adults' => 'integer',
        'pool_kids' => 'integer',
        'discount_amount' => 'decimal:2',
        'reward_points_used' => 'integer',
        'reward_discount' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function accommodations(): BelongsToMany
    {
        return $this->belongsToMany(
            Accommodation::class,
            'booking_accommodation',
            'booking_id',
            'accommodation_id'
        )
            ->withPivot('price_at_booking')
            ->withTimestamps();
    }

    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }

    public function paymentLogs()
    {
        return $this->hasMany(PaymentLog::class)->latest();
    }

    public function getNetTotalAttribute(): float
    {
        $subtotal = (float) ($this->accommodation_total ?? 0)
                  + (float) ($this->facility_total ?? 0);

        $discount = (float) ($this->discount_amount ?? 0);
        $rewardDiscount = (float) ($this->reward_discount ?? 0);

        return $subtotal - $discount - $rewardDiscount;
    }

    // FIXED ACCESSOR: Iniiwasan ang "Room Room 2"
    public function getAccommodationsAttribute($value)
    {
        $formatNames = function ($accommodations) {
            return $accommodations->map(function ($acc) {
                $type = trim($acc->type ?? '');
                $name = trim($acc->name ?? '');

                // Kung ang name ay nagsisimula na sa type (e.g. "Room 2" at type ay "Room")
                // ibalik lang ang name para hindi maging "Room Room 2"
                if ($type && str_starts_with(strtolower($name), strtolower($type))) {
                    return $name;
                }

                // Kung may type at hindi nagsisimula sa type ang name, pagsamahin
                if ($type) {
                    return $type . ' ' . $name;
                }

                return $name;
            })->filter()->implode(', ');
        };

        if ($this->relationLoaded('accommodations')) {
            $names = $formatNames($this->relations['accommodations']);
            if (!empty($names)) {
                return $names;
            }
        }

        if ($this->accommodations()->exists()) {
            $names = $formatNames($this->accommodations()->get());
            if (!empty($names)) {
                return $names;
            }
        }

        return $value;
    }
}