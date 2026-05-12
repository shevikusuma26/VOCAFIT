<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'user_id',
        'class_id',
        'status',
        'attended',
        'booked_at',
        'attended_at',
        'coach_note',
    ];

    protected $casts = [
        'booked_at'   => 'datetime',
        'attended_at' => 'datetime',
        'attended'    => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function gymClass()
    {
        return $this->belongsTo(GymClass::class, 'class_id');
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'booked'   => 'Terdaftar',
            'attended' => 'Hadir',
            'absent'   => 'Tidak Hadir',
            'cancelled'=> 'Dibatalkan',
            default    => '-',
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'booked'    => '#1565C0',
            'attended'  => '#059669',
            'absent'    => '#DC2626',
            'cancelled' => '#6B7280',
            default     => '#6B7280',
        };
    }
}
