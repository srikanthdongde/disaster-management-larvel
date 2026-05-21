<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Disaster Model
 * Unit VI — Model creation
 *
 * @property int    $id
 * @property string $name
 * @property string $icon
 * @property string $category       Natural|Man-Made|Biological|Technological
 * @property string $severity       Low|Medium|High|Extreme
 * @property string $description
 * @property string $regions
 * @property string $season
 * @property string $warning_signs  JSON array
 * @property string $before_tips    JSON array
 * @property string $during_tips    JSON array
 * @property string $after_tips     JSON array
 * @property string $kit_items      JSON array
 */
class Disaster extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'icon', 'category', 'severity',
        'description', 'regions', 'season',
        'warning_signs', 'before_tips', 'during_tips', 'after_tips', 'kit_items',
    ];

    protected $casts = [
        'warning_signs' => 'array',
        'before_tips'   => 'array',
        'during_tips'   => 'array',
        'after_tips'    => 'array',
        'kit_items'     => 'array',
    ];

    /** Scope: filter by category */
    public function scopeNatural($query)    { return $query->where('category', 'Natural'); }
    public function scopeManMade($query)    { return $query->where('category', 'Man-Made'); }
    public function scopeByCategory($query, $cat) { return $query->where('category', $cat); }

    /** Scope: filter by severity */
    public function scopeHighPriority($query) {
        return $query->whereIn('severity', ['High', 'Extreme']);
    }

    /** Normalize JSON/list columns for views and forms. */
    public function listField(string $field): array
    {
        $value = $this->getAttribute($field);

        if (is_array($value)) {
            return $value;
        }

        if (is_string($value) && $value !== '') {
            $decoded = json_decode($value, true);

            return is_array($decoded) ? $decoded : [];
        }

        return [];
    }
}
