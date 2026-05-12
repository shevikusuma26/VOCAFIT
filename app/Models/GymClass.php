<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GymClass extends Model
{
    protected $table = 'classes';

    protected $fillable = [
        'coach_id',
        'name',
        'description',
        'image',
        'type',
        'schedule_date',
        'schedule_time',
        'duration_minutes',
        'capacity',
        'location',
        'status',
        'requires_membership',
    ];

    protected $casts = [
        'schedule_date' => 'date',
        'requires_membership' => 'boolean',
    ];

    public function coach()
    {
        return $this->belongsTo(User::class, 'coach_id');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'class_id');
    }

    public function confirmedBookings()
    {
        return $this->hasMany(Booking::class, 'class_id')->where('status', '!=', 'cancelled');
    }

    public function availableSlots(): int
    {
        return $this->capacity - $this->confirmedBookings()->count();
    }

    public function isFullyBooked(): bool
    {
        return $this->availableSlots() <= 0;
    }

    public function getTypeIconAttribute(): string
    {
        return match($this->type) {
            'senam' => 'bi-activity',
            'boxing' => 'bi-hand-index-thumb',
            'yoga' => 'bi-peace',
            'pilates' => 'bi-person-arms-up',
            'zumba' => 'bi-music-note-beamed',
            'crossfit' => 'bi-lightning',
            default => 'bi-star',
        };
    }
}
