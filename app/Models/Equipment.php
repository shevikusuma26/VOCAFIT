<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equipment extends Model
{
    protected $table = 'equipments';

    protected $fillable = [
        'name',
        'category',
        'status',
        'description',
        'image',
        'quantity',
        'purchase_date',
        'maintenance_note',
    ];

    protected $casts = [
        'purchase_date' => 'date',
    ];

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'good' => 'Baik',
            'damaged' => 'Rusak',
            'maintenance' => 'Dalam Perbaikan',
            default => '-',
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'good' => 'success',
            'damaged' => 'danger',
            'maintenance' => 'warning',
            default => 'secondary',
        };
    }
}
