<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Assignment Model
 * 
 * Links a waste request to a collector, tracking the lifecycle
 * from assignment through completion with proof of collection.
 */
class Assignment extends Model
{
    use HasFactory;

    protected $fillable = [
        'waste_request_id',
        'collector_id',
        'route_id',
        'status',
        'accepted_at',
        'started_at',
        'completed_at',
        'proof_image',
        'collector_notes',
    ];

    protected function casts(): array
    {
        return [
            'accepted_at' => 'datetime',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    // ──────────────────────────────────────────
    // Relationships
    // ──────────────────────────────────────────

    /** The waste request this assignment is for */
    public function wasteRequest()
    {
        return $this->belongsTo(WasteRequest::class);
    }

    /** The collector assigned */
    public function collector()
    {
        return $this->belongsTo(User::class, 'collector_id');
    }

    /** The route this assignment belongs to */
    public function route()
    {
        return $this->belongsTo(CollectionRoute::class, 'route_id');
    }
}
