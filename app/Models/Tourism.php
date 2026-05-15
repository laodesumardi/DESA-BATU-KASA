<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tourism extends Model
{
    use HasFactory;

    protected $table = 'tourism';

    protected $fillable = [
        'name',
        'description',
        'location',
        'entrance_fee',
        'operational_hours',
        'contact',
        'facilities',
        'images',
        'latitude',
        'longitude',
        'is_active'
    ];

    protected $casts = [
        'entrance_fee' => 'decimal:2',
        'images' => 'array',
        'is_active' => 'boolean',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
    ];

    // Accessors
    public function getFormattedFeeAttribute()
    {
        return 'Rp ' . number_format($this->entrance_fee, 0, ',', '.');
    }

    public function getImagesUrlsAttribute()
    {
        if (!$this->images) return [];
        return array_map(function ($image) {
            return asset('storage/' . $image);
        }, $this->images);
    }

    public function getFacilitiesListAttribute()
    {
        return $this->facilities ? explode(',', $this->facilities) : [];
    }

    public function getMapUrlAttribute()
    {
        if ($this->latitude && $this->longitude) {
            return "https://www.openstreetmap.org/?mlat={$this->latitude}&mlon={$this->longitude}#map=15/{$this->latitude}/{$this->longitude}";
        }
        return null;
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeNearby($query, $lat, $lng, $distance = 10)
    {
        // Haversine formula untuk mencari lokasi terdekat (dalam km)
        return $query->selectRaw("*, (6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude)))) as distance", [$lat, $lng, $lat])
            ->having('distance', '<', $distance)
            ->orderBy('distance');
    }
}
