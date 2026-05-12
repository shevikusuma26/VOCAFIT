<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Membership extends Model
{
    protected $fillable = [
        'user_id',
        'membership_price_id',
        'start_date',
        'end_date',
        'status',
        'price_paid',
        'notes',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function membershipPrice()
    {
        return $this->belongsTo(MembershipPrice::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function isExpired(): bool
    {
        return $this->end_date->isPast();
    }

    public function daysRemaining(): int
    {
        if ($this->isExpired()) return 0;
        return now()->diffInDays($this->end_date);
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'active' => 'Aktif',
            'inactive' => 'Tidak Aktif',
            'expired' => 'Kadaluarsa',
            default => '-',
        };
    }

    // Auto-expire check
    protected static function booted()
    {
        static::retrieved(function ($membership) {
            if ($membership->status === 'active' && $membership->end_date->isPast()) {
                $membership->update(['status' => 'expired']);
            }
        });
    }
}
