<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UMKM extends Model
{
    use HasFactory;

    protected $table = 'umkms';

    protected $fillable = [
        'business_name',
        'owner_name',
        'address',
        'phone',
        'email',
        'social_media',
        'business_permit',
        'status'
    ];

    protected $casts = [
        'status' => 'string',
    ];

    // Relationships
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    // Accessors
    public function getStatusLabelAttribute()
    {
        return $this->status == 'active' ? 'Aktif' : 'Tidak Aktif';
    }

    public function getStatusBadgeAttribute()
    {
        return $this->status == 'active' ? 'success' : 'danger';
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeSearch($query, $search)
    {
        return $query->where('business_name', 'like', "%{$search}%")
            ->orWhere('owner_name', 'like', "%{$search}%");
    }
}
