<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aspiration extends Model
{
    use HasFactory;

    protected $table = 'aspirations';

    protected $fillable = [
        'submitter_name',
        'phone',
        'message',
        'category',
        'status',
        'response',
        'responded_by',
        'response_date'
    ];

    protected $casts = [
        'response_date' => 'date',
    ];

    // Relationships
    public function responder()
    {
        return $this->belongsTo(User::class, 'responded_by');
    }

    // Accessors
    public function getCategoryLabelAttribute()
    {
        $categories = [
            'suggestion' => 'Saran',
            'criticism' => 'Kritik',
            'complaint' => 'Keluhan',
            'proposal' => 'Usulan'
        ];
        return $categories[$this->category] ?? 'Unknown';
    }

    public function getStatusLabelAttribute()
    {
        $statuses = [
            'pending' => 'Menunggu',
            'processed' => 'Diproses',
            'responded' => 'Direspon',
            'closed' => 'Ditutup'
        ];
        return $statuses[$this->status] ?? 'Unknown';
    }

    public function getStatusBadgeAttribute()
    {
        $badges = [
            'pending' => 'warning',
            'processed' => 'info',
            'responded' => 'success',
            'closed' => 'secondary'
        ];
        return $badges[$this->status] ?? 'dark';
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    public function scopeUnresponded($query)
    {
        return $query->whereNull('response');
    }
}
