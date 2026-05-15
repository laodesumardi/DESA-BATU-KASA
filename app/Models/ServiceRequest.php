<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceRequest extends Model
{
    use HasFactory;

    protected $table = 'service_requests';

    protected $fillable = [
        'request_number',
        'resident_id',
        'service_id',
        'additional_info',
        'attachments',
        'status',
        'notes',
        'completed_date',
        'result_file'
    ];

    protected $casts = [
        'attachments' => 'array',
        'completed_date' => 'date',
    ];

    // Boot method untuk auto-generate request number
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($request) {
            $request->request_number = 'SR-' . date('Ymd') . '-' . rand(1000, 9999);
        });
    }

    // Relationships
    public function resident()
    {
        return $this->belongsTo(Resident::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    // Accessors
    public function getStatusLabelAttribute()
    {
        $statuses = [
            'pending' => 'Menunggu',
            'processing' => 'Diproses',
            'completed' => 'Selesai',
            'rejected' => 'Ditolak'
        ];
        return $statuses[$this->status] ?? 'Unknown';
    }

    public function getStatusBadgeAttribute()
    {
        $badges = [
            'pending' => 'warning',
            'processing' => 'info',
            'completed' => 'success',
            'rejected' => 'danger'
        ];
        return $badges[$this->status] ?? 'secondary';
    }

    public function getResultFileUrlAttribute()
    {
        return $this->result_file ? asset('storage/' . $this->result_file) : null;
    }

    // Scopes
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByResident($query, $residentId)
    {
        return $query->where('resident_id', $residentId);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }
}
