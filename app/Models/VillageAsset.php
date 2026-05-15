<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VillageAsset extends Model
{
    use HasFactory;

    protected $table = 'village_assets';

    protected $fillable = [
        'name',
        'type',
        'description',
        'value',
        'location',
        'status',
        'ownership_proof',
        'acquisition_date',
        'photo'
    ];

    protected $casts = [
        'value' => 'decimal:2',
        'acquisition_date' => 'date',
    ];

    // Accessors
    public function getPhotoUrlAttribute()
    {
        return $this->photo ? asset('storage/' . $this->photo) : null;
    }

    public function getStatusBadgeAttribute()
    {
        $badges = [
            'Aktif' => 'success',
            'Rusak' => 'danger',
            'Dihapus' => 'secondary'
        ];
        return $badges[$this->status] ?? 'info';
    }

    // Scopes
    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'Aktif');
    }

    public function scopeByValue($query, $min = null, $max = null)
    {
        if ($min) $query->where('value', '>=', $min);
        if ($max) $query->where('value', '<=', $max);
        return $query;
    }
}
