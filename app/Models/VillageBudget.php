<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VillageBudget extends Model
{
    use HasFactory;

    protected $table = 'village_budgets';

    protected $fillable = [
        'year',
        'type',
        'category',
        'description',
        'amount',
        'realization',
        'source',
        'date',
        'document_file'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'realization' => 'decimal:2',
        'date' => 'date',
    ];

    // Accessors
    public function getTypeLabelAttribute()
    {
        return $this->type == 'income' ? 'Pendapatan' : 'Pengeluaran';
    }

    public function getRemainingAttribute()
    {
        return $this->amount - $this->realization;
    }

    public function getRealizationPercentageAttribute()
    {
        if ($this->amount == 0) return 0;
        return round(($this->realization / $this->amount) * 100, 2);
    }

    public function getDocumentUrlAttribute()
    {
        return $this->document_file ? asset('storage/' . $this->document_file) : null;
    }

    // Scopes
    public function scopeByYear($query, $year)
    {
        return $query->where('year', $year);
    }

    public function scopeIncome($query)
    {
        return $query->where('type', 'income');
    }

    public function scopeExpenditure($query)
    {
        return $query->where('type', 'expenditure');
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }
}
