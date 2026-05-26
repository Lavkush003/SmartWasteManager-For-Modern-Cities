<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * User Model
 * 
 * Represents all system users: Admin, Collector, and Citizen.
 * Role-based access control is implemented via the 'role' column.
 */
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'address',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // ──────────────────────────────────────────
    // Role Helpers
    // ──────────────────────────────────────────

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isCollector(): bool
    {
        return $this->role === 'collector';
    }

    public function isUser(): bool
    {
        return $this->role === 'user';
    }

    // ──────────────────────────────────────────
    // Relationships
    // ──────────────────────────────────────────

    /** Waste pickup requests made by this user (citizen) */
    public function wasteRequests()
    {
        return $this->hasMany(WasteRequest::class);
    }

    /** Assignments where this user is the collector */
    public function assignments()
    {
        return $this->hasMany(Assignment::class, 'collector_id');
    }

    /** Notifications for this user */
    public function notificationsLog()
    {
        return $this->hasMany(NotificationLog::class);
    }

    /** Routes assigned to this collector */
    public function assignedRoutes()
    {
        return $this->hasMany(CollectionRoute::class, 'assigned_collector_id');
    }
}
