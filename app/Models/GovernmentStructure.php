<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GovernmentStructure extends Model
{
    use HasFactory;

    protected $table = 'government_structures';

    protected $fillable = [
        'position',
        'name',
        'nip',
        'photo',
        'duties',
        'order_number',
        'type',
        'parent_id',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Relationships
    public function parent()
    {
        return $this->belongsTo(GovernmentStructure::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(GovernmentStructure::class, 'parent_id');
    }

    // Accessors
    public function getPhotoUrlAttribute()
    {
        return $this->photo ? asset('storage/' . $this->photo) : null;
    }

    public function getTypeLabelAttribute()
    {
        $types = [
            'desa' => 'Perangkat Desa',
            'bpd' => 'BPD',
            'lembaga' => 'Lembaga Kemasyarakatan',
            'rt_rw' => 'RT/RW'
        ];
        return $types[$this->type] ?? 'Unknown';
    }

    // Scopes
    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order_number');
    }
}
