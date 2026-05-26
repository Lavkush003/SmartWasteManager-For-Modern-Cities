<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * WasteRequest Model
 * 
 * Represents a citizen's waste pickup request with location,
 * waste type, scheduling, and status tracking.
 */
class WasteRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'description',
        'location_address',
        'latitude',
        'longitude',
        'preferred_date',
        'preferred_time',
        'image_path',
        'status',
        'estimated_weight',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'preferred_date' => 'date',
            'latitude' => 'decimal:8',
            'longitude' => 'decimal:8',
            'estimated_weight' => 'decimal:2',
        ];
    }

    // ──────────────────────────────────────────
    // Status Constants
    // ──────────────────────────────────────────

    const STATUS_PENDING = 'pending';
    const STATUS_ASSIGNED = 'assigned';
    const STATUS_ACCEPTED = 'accepted';
    const STATUS_IN_PROGRESS = 'in_progress';
    const STATUS_COLLECTED = 'collected';
    const STATUS_COMPLETED = 'completed';
    const STATUS_CANCELLED = 'cancelled';

    // ──────────────────────────────────────────
    // Relationships
    // ──────────────────────────────────────────

    /** The citizen who created this request */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /** The waste category for this request */
    public function category()
    {
        return $this->belongsTo(WasteCategory::class, 'category_id');
    }

    /** The assignment (collector) for this request */
    public function assignment()
    {
        return $this->hasOne(Assignment::class);
    }

    // ──────────────────────────────────────────
    // Helpers
    // ──────────────────────────────────────────

    /** Get a human-readable status label */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'Pending',
            'assigned' => 'Assigned',
            'accepted' => 'Accepted',
            'in_progress' => 'In Progress',
            'collected' => 'Collected',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled',
            default => ucfirst($this->status),
        };
    }

    /** Get CSS class for status badge */
    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'warning',
            'assigned' => 'info',
            'accepted' => 'primary',
            'in_progress' => 'primary',
            'collected' => 'success',
            'completed' => 'success',
            'cancelled' => 'danger',
            default => 'secondary',
        };
    }
}
