<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VillageStatistic extends Model
{
    use HasFactory;

    protected $table = 'village_statistics';

    protected $fillable = [
        'category',
        'subcategory',
        'count',
        'year'
    ];

    protected $casts = [
        'count' => 'integer',
        'year' => 'integer',
    ];

    // Accessors
    public function getCategoryLabelAttribute()
    {
        $categories = [
            'pendidikan' => 'Pendidikan',
            'pekerjaan' => 'Pekerjaan',
            'agama' => 'Agama',
            'usia' => 'Usia',
            'kesehatan' => 'Kesehatan'
        ];
        return $categories[$this->category] ?? ucfirst($this->category);
    }

    // Scopes
    public function scopeByYear($query, $year)
    {
        return $query->where('year', $year);
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    public function scopeLatestYear($query)
    {
        return $query->orderBy('year', 'desc');
    }

    // Methods
    public static function getTotalByCategory($category, $year = null)
    {
        $query = self::where('category', $category);
        if ($year) {
            $query->where('year', $year);
        }
        return $query->sum('count');
    }
}
