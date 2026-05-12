<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'category',
        'identity_file',
        'status',
        'qr_token',
        'address',
        'birth_date',
        'gender',
        'avatar',
        'rejection_note',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'birth_date' => 'date',
        ];
    }

    // Category labels
    public function getCategoryLabelAttribute(): string
    {
        return match($this->category) {
            'mahasiswa_vokasi' => 'Mahasiswa Vokasi UNESA',
            'mahasiswa_unesa' => 'Mahasiswa UNESA',
            'dosen_karyawan' => 'Dosen/Karyawan UNESA',
            'umum' => 'Umum',
            default => '-',
        };
    }

    // Status label
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending' => 'Menunggu Verifikasi',
            'active' => 'Aktif',
            'inactive' => 'Nonaktif',
            default => '-',
        };
    }

    // Relationships
    public function memberships()
    {
        return $this->hasMany(Membership::class);
    }

    public function activeMembership()
    {
        return $this->hasOne(Membership::class)->where('status', 'active')->latestOfMany();
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function classes()
    {
        return $this->hasMany(GymClass::class, 'coach_id');
    }

    public function userNotifications()
    {
        return $this->hasMany(Notification::class);
    }

    // Helpers
    public function hasActiveMembership(): bool
    {
        return $this->memberships()
            ->where('status', 'active')
            ->where('end_date', '>=', now()->toDateString())
            ->exists();
    }

    public function getActiveMembership()
    {
        return $this->memberships()
            ->where('status', 'active')
            ->where('end_date', '>=', now()->toDateString())
            ->latest()
            ->first();
    }
}
