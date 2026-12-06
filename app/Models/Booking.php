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
        'is_senior_pwd',
        'senior_pwd_count',
        'senior_pwd_id',
        'senior_pwd_id_proof',
        'senior_pwd_others',
        'senior_pwd_status',
        'senior_pwd_rejection_reason',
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
        'is_senior_pwd' => 'boolean',
        'senior_pwd_count' => 'integer',
        'senior_pwd_others' => 'array',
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

    /**
     * ✅ IISANG COMPUTATION — ginagamit ng store, confirmation, print, PDF, at admin.
     *
     * VAT treatment (RA 9994 & RA 10754):
     *   1. Hatiin muna sa 1.12 ang senior share (VAT-exempt na portion).
     *   2. Bawas 20% discount sa net (VAT-exempt) amount.
     *   3. Ang natitirang regular guests = VATable sales.
     *
     * Promo at Senior/PWD: isa lang ang ilalapat (promo > 0 = promo ang nanalo).
     *
     * Senior/PWD ay pwedeng adult O kid. Una silang binibilang sa adults,
     * ang sobra ay binibilang sa kids (kid rates).
     */
    public static function computeBreakdown(array $d): array
    {
        $acc        = (float) ($d['accommodation_total'] ?? 0);
        $adults     = (int)   ($d['adults'] ?? 0);
        $kids       = (int)   ($d['kids'] ?? 0);
        $poolAdults = (int)   ($d['pool_adults'] ?? 0);
        $poolKids   = (int)   ($d['pool_kids'] ?? 0);
        $entAdult   = (float) ($d['entrance_adult_rate'] ?? 0);
        $entKid     = (float) ($d['entrance_child_rate'] ?? 0);
        $poolAdultR = (float) ($d['swimming_adult_rate'] ?? 0);
        $poolKidR   = (float) ($d['swimming_child_rate'] ?? 0);
        $promo      = max(0, (float) ($d['promo'] ?? 0));
        $reward     = max(0, (float) ($d['reward'] ?? 0));

        $entranceTotal = ($adults * $entAdult) + ($kids * $entKid);
        $poolTotal     = ($poolAdults * $poolAdultR) + ($poolKids * $poolKidR);
        $subtotal      = $acc + $entranceTotal + $poolTotal;
        $guests        = max(1, $adults + $kids);

        // Senior/PWD: hindi pwedeng lumampas sa TOTAL guests (adults + kids)
        $seniorCount = $promo > 0
            ? 0
            : min((int) ($d['senior_count'] ?? 0), $guests);

        $seniorAdults = min($seniorCount, $adults);
        $seniorKids   = $seniorCount - $seniorAdults;

        // ------------------------------------------------------------
        // SENIOR / PWD SHARE
        // ------------------------------------------------------------
        $seniorGross = 0.0;
        if ($seniorCount > 0) {
            $seniorGross = ($seniorCount * $acc / $guests)
                         + ($seniorAdults * $entAdult)
                         + ($seniorKids * $entKid)
                         + (min($seniorAdults, $poolAdults) * $poolAdultR)
                         + (min($seniorKids, $poolKids) * $poolKidR);
        }

        // VAT-exempt na net amount ng senior (hatiin sa 1.12)
        $seniorNet = $seniorGross / 1.12;

        // 20% statutory discount sa net amount
        $seniorPays = $seniorNet * 0.80;

        // Total benefit ng senior (VAT portion + 20% discount)
        $seniorBenefit = $seniorGross - $seniorPays;

        // ------------------------------------------------------------
        // REGULAR GUESTS (VATable)
        // ------------------------------------------------------------
        $regularGross  = max(0, $subtotal - $seniorGross - $promo);
        $rewardApplied = min($reward, $regularGross);
        $regular       = $regularGross - $rewardApplied;

        // VATable sales = regular / 1.12
        $vatable = $regular / 1.12;
        $vat     = $regular - $vatable;

        // ------------------------------------------------------------
        // GRAND TOTAL = regular (VATable) + senior pays (VAT-exempt net of 20%)
        // ------------------------------------------------------------
        $grandTotal = $regular + $seniorPays;

        return [
            'entrance_total'   => round($entranceTotal, 2),
            'pool_total'       => round($poolTotal, 2),
            'subtotal'         => round($subtotal, 2),
            'senior_applied'   => $seniorCount > 0,
            'senior_count'     => $seniorCount,
            'senior_gross'     => round($seniorGross, 2),
            'senior_net'       => round($seniorNet, 2),
            'senior_pays'      => round($seniorPays, 2),
            'senior_benefit'   => round($seniorBenefit, 2),
            'vat_exempt_sales' => round($seniorNet, 2),
            'promo'            => round($promo, 2),
            'reward'           => round($rewardApplied, 2),
            'vatable_sales'    => round($vatable, 2),
            'vat'              => round($vat, 2),
            'total'            => round($grandTotal, 2),
        ];
    }

    public function getBreakdownAttribute(): array
    {
        return self::computeBreakdown([
            'accommodation_total' => $this->accommodation_total,
            'adults'              => $this->number_of_adults,
            'kids'                => $this->number_of_kids,
            'pool_adults'         => $this->pool_adults,
            'pool_kids'           => $this->pool_kids,
            'entrance_adult_rate' => $this->entrance_adult_rate ?? 100,
            'entrance_child_rate' => $this->entrance_child_rate ?? 20,
            'swimming_adult_rate' => $this->swimming_adult_rate ?? 60,
            'swimming_child_rate' => $this->swimming_child_rate ?? 60,
            'promo'               => $this->discount_amount,
            'reward'              => $this->reward_discount,
            'senior_count'        => $this->is_senior_pwd ? max(1, (int) $this->senior_pwd_count) : 0,
        ]);
    }

    /**
     * Lahat ng Senior/PWD (ID number + proof photo + review status): #1 + #2 pataas.
     *
     * #1 ay galing sa columns (senior_pwd_*), #2 pataas ay galing sa senior_pwd_others JSON.
     * status: null | 'Rejected' | 'Resubmitted'
     */
    public function getSeniorEntriesAttribute(): array
    {
        $entries = [];

        if ($this->senior_pwd_id || $this->senior_pwd_id_proof) {
            $entries[] = [
                'id'               => $this->senior_pwd_id,
                'proof'            => $this->senior_pwd_id_proof,
                'status'           => $this->senior_pwd_status,
                'rejection_reason' => $this->senior_pwd_rejection_reason,
            ];
        }

        foreach ((array) $this->senior_pwd_others as $other) {
            $entries[] = [
                'id'               => $other['id'] ?? null,
                'proof'            => $other['proof'] ?? null,
                'status'           => $other['status'] ?? null,
                'rejection_reason' => $other['rejection_reason'] ?? null,
            ];
        }

        return $entries;
    }

    /**
     * True kapag may rejected na proof (GCash o Senior/PWD ID) na kailangang i-resend ng customer.
     */
    public function getActionNeededAttribute(): bool
    {
        if ($this->status !== 'Pending') {
            return false;
        }

        if ($this->payment_method === 'GCash' && $this->payment_status === 'Rejected') {
            return true;
        }

        return collect($this->senior_entries)
            ->contains(fn ($e) => ($e['status'] ?? null) === 'Rejected');
    }

    public function getNetTotalAttribute(): float
    {
        return (float) $this->breakdown['total'];
    }

    // FIXED ACCESSOR: Iniiwasan ang "Room Room 2"
    public function getAccommodationsAttribute($value)
    {
        $formatNames = function ($accommodations) {
            return $accommodations->map(function ($acc) {
                $type = trim($acc->type ?? '');
                $name = trim($acc->name ?? '');

                if ($type && str_starts_with(strtolower($name), strtolower($type))) {
                    return $name;
                }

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