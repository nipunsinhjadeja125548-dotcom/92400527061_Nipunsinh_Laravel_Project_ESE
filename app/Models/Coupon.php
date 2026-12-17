<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = ['couponCode', 'discountType', 'discountValue', 'validFrom', 'validUntil', 'status'];

    protected $casts = [
        'validFrom' => 'date',
        'validUntil' => 'date',
        'discountValue' => 'decimal:2',
    ];

    public function isExpired(): bool
    {
        return $this->validUntil->endOfDay()->isPast();
    }

    public function isNotStarted(): bool
    {
        return $this->validFrom->startOfDay()->isFuture();
    }

    public function isValid(): bool
    {
        return $this->status === 'Active' && ! $this->isExpired() && ! $this->isNotStarted();
    }

    /** valid | expired | inactive | upcoming */
    public function state(): string
    {
        if ($this->isExpired()) return 'expired';
        if ($this->status !== 'Active') return 'inactive';
        if ($this->isNotStarted()) return 'upcoming';
        return 'valid';
    }

    public function stateLabel(): string
    {
        return ['valid' => 'Valid', 'expired' => 'Expired', 'inactive' => 'Inactive', 'upcoming' => 'Upcoming'][$this->state()];
    }

    public function validityMessage(): string
    {
        return match ($this->state()) {
            'inactive' => 'Invalid - coupon is Inactive.',
            'expired' => 'Invalid - coupon has Expired.',
            'upcoming' => 'Not yet valid - coupon starts on ' . $this->validFrom->format('d M Y') . '.',
            default => 'Valid - coupon can be used (' . $this->daysLeft() . ' days left).',
        };
    }

    public function daysLeft(): int
    {
        return max(0, (int) now()->startOfDay()->diffInDays($this->validUntil->startOfDay(), false));
    }

    /** Remaining life of the coupon in % (0-100) */
    public function lifePercent(): int
    {
        if ($this->isExpired()) return 0;
        if ($this->isNotStarted()) return 100;
        $total = max(1, (int) $this->validFrom->diffInDays($this->validUntil));
        return (int) min(100, round($this->daysLeft() / $total * 100));
    }

    public function displayValue(): string
    {
        $v = (float) $this->discountValue;
        return $this->discountType === 'Percentage'
            ? rtrim(rtrim(number_format($v, 2), '0'), '.') . '%'
            : '₹' . rtrim(rtrim(number_format($v, 2), '0'), '.');
    }

    public function scopeSearch($q, ?string $code, ?string $status)
    {
        return $q->when($code, fn ($x) => $x->where('couponCode', 'like', "%{$code}%"))
            ->when($status === 'Expired', fn ($x) => $x->where('validUntil', '<', now()->toDateString()))
            ->when(in_array($status, ['Active', 'Inactive']), fn ($x) => $x->where('status', $status));
    }
}
