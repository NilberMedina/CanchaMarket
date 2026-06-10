<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cancha extends Model
{
    protected $fillable = [
        'name',
        'address',
        'latitude',
        'longitude',
        'distance',
        'sport_type',
        'grass_type',
        'has_lighting',
        'has_dressing_rooms',
        'has_stands',
        'has_parking',
        'price_per_hour',
        'availability_status',
        'rating',
        'reviews_count',
        'description',
    ];

    protected $casts = [
        'has_lighting' => 'boolean',
        'has_dressing_rooms' => 'boolean',
        'has_stands' => 'boolean',
        'has_parking' => 'boolean',
        'price_per_hour' => 'decimal:2',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'distance' => 'decimal:2',
    ];

    public function getAvailabilityLabelAttribute()
    {
        $statuses = [
            0 => 'Ocupada',
            1 => 'Disponible',
            2 => 'Mantenimiento'
        ];
        return $statuses[$this->availability_status] ?? 'Desconocido';
    }

    public function getRatingBadgeAttribute()
    {
        if (!$this->rating) return 'Sin calificación';
        return $this->rating . ' (' . $this->reviews_count . ')';
    }
}
