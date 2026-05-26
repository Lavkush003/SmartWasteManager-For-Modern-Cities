<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * WasteCategory Model
 * 
 * Categorizes waste into types: Dry, Wet, Hazardous, E-Waste, etc.
 * Provides segregation guidelines for citizens.
 */
class WasteCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'icon',
        'color',
        'guidelines',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    // ──────────────────────────────────────────
    // Relationships
    // ──────────────────────────────────────────

    /** All waste requests under this category */
    public function wasteRequests()
    {
        return $this->hasMany(WasteRequest::class, 'category_id');
    }
}
