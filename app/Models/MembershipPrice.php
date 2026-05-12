<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MembershipPrice extends Model
{
    protected $fillable = [
        'category',
        'category_label',
        'price',
        'duration_days',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    public function memberships()
    {
        return $this->hasMany(Membership::class);
    }
}
