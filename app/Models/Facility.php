<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    protected $fillable = [
        'name',
        'category',
        'description',
        'image_path',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function rooms()
    {
        return $this->belongsToMany(
            Room::class,
            'room_facilities'
        )->withTimestamps();
    }

    public function getCategoryLabelAttribute(): string
    {
        return match ($this->category) {
            'property' => 'Property Facilities',
            'amenity' => 'Room Amenities',
            'service' => 'Villa Services',
            default => 'Uncategorized',
        };
    }
}
