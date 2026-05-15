<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;  // Tambahkan ini

class Resident extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'residents';

    protected $fillable = [
        'nik',
        'nkk',
        'full_name',
        'place_of_birth',
        'date_of_birth',
        'gender',
        'blood_type',
        'address',
        'rt_rw',
        'hamlet',
        'marital_status',
        'occupation',
        'education',
        'citizenship',
        'phone',
        'family_status',
        'is_active'
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'is_active' => 'boolean',
        'deleted_at' => 'datetime',
    ];

    // Relationships
    public function user()
    {
        return $this->hasOne(User::class);
    }

    public function serviceRequests()
    {
        return $this->hasMany(ServiceRequest::class);
    }

    // Accessors
    public function getAgeAttribute(): int
    {
        return $this->date_of_birth->age;
    }

    public function getGenderLabelAttribute(): string
    {
        return $this->gender == 'L' ? 'Laki-laki' : 'Perempuan';
    }

    public function getFullAddressAttribute(): string
    {
        return "{$this->address}, RT/RW {$this->rt_rw}, Dusun {$this->hamlet}";
    }

    // Mutators dengan Type Hint
    public function setNikAttribute(?string $value): void
    {
        $this->attributes['nik'] = preg_replace('/[^0-9]/', '', $value ?? '');
    }

    // Scopes dengan Type Hints
    public function scopeByGender(Builder $query, string $gender): Builder
    {
        return $query->where('gender', $gender);
    }

    public function scopeByHamlet(Builder $query, string $hamlet): Builder
    {
        return $query->where('hamlet', $hamlet);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeSearch(Builder $query, string $search): Builder
    {
        return $query->where('full_name', 'like', "%{$search}%")
            ->orWhere('nik', 'like', "%{$search}%")
            ->orWhere('nkk', 'like', "%{$search}%");
    }
}
