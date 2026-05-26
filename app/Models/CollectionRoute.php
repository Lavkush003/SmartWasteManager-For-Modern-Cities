<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * CollectionRoute Model
 * 
 * Represents a planned waste collection route for a specific
 * area and date, assigned to a collector.
 */
class CollectionRoute extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'area',
        'date',
        'status',
        'assigned_collector_id',
        'start_time',
        'end_time',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'start_time' => 'datetime:H:i',
            'end_time' => 'datetime:H:i',
        ];
    }

    // ──────────────────────────────────────────
    // Relationships
    // ──────────────────────────────────────────

    /** The collector assigned to this route */
    public function collector()
    {
        return $this->belongsTo(User::class, 'assigned_collector_id');
    }

    /** Assignments on this route */
    public function assignments()
    {
        return $this->hasMany(Assignment::class, 'route_id');
    }
}
