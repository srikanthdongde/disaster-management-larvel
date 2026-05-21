<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Alert Model — Unit VI
 */
class Alert extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'description', 'region', 'severity',
        'instructions', 'issued_by', 'is_active',
    ];

    protected $casts = [
        'is_active'  => 'boolean',
        'created_at' => 'datetime',
    ];

    public function scopeActive($query) {
        return $query->where('is_active', true);
    }

    public function scopeForRegion($query, string $region) {
        return $query->where('region', 'LIKE', "%{$region}%")
                     ->orWhere('region', 'All India');
    }
}
