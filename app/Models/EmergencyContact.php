<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmergencyContact extends Model
{
    use HasFactory;

    protected $table = 'emergency_contacts';

    protected $fillable = [
        'institution',
        'phone',
        'address',
        'type',
        'order_number',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function getTypeLabelAttribute()
    {
        $types = [
            'police' => 'Kepolisian',
            'military' => 'TNI',
            'health' => 'Kesehatan',
            'fire' => 'Pemadam Kebakaran',
            'disaster' => 'Bencana Alam'
        ];
        return $types[$this->type] ?? 'Lainnya';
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
