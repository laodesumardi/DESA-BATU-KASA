<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Event extends Model
{
    use HasFactory;

    protected $table = 'events';

    protected $fillable = [
        'title',
        'description',
        'location',
        'start_date',
        'end_date',
        'organizer',
        'contact_person',
        'status'
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];

    // Accessors
    public function getStatusLabelAttribute()
    {
        $statuses = [
            'planning' => 'Perencanaan',
            'ongoing' => 'Berlangsung',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan'
        ];
        return $statuses[$this->status] ?? 'Unknown';
    }

    public function getStatusBadgeAttribute()
    {
        $badges = [
            'planning' => 'warning',
            'ongoing' => 'primary',
            'completed' => 'success',
            'cancelled' => 'danger'
        ];
        return $badges[$this->status] ?? 'secondary';
    }

    public function getFormattedDateAttribute()
    {
        return Carbon::parse($this->start_date)->format('d F Y H:i');
    }

    public function getDateRangeAttribute()
    {
        $start = Carbon::parse($this->start_date)->format('d F Y');
        $end = Carbon::parse($this->end_date)->format('d F Y');

        if ($start == $end) {
            return $start;
        }
        return "{$start} - {$end}";
    }

    // Scopes
    public function scopeUpcoming($query)
    {
        return $query->where('start_date', '>=', now())
            ->where('status', 'planning');
    }

    public function scopeOngoing($query)
    {
        return $query->where('start_date', '<=', now())
            ->where('end_date', '>=', now())
            ->where('status', 'ongoing');
    }

    public function scopePast($query)
    {
        return $query->where('end_date', '<', now())
            ->orWhere('status', 'completed');
    }

    public function scopeByDateRange($query, $start, $end)
    {
        return $query->whereBetween('start_date', [$start, $end]);
    }
}
