<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    /**
     * Spatie Permission Guard
     */
    protected $guard_name = 'admin';

    /*
    |--------------------------------------------------------------------------
    | Mass Assignable
    |--------------------------------------------------------------------------
    */
    protected $fillable = [
        'name',
        'email',
        'password',
        'facility_id',

        // Optional profile fields (used if user doubles as visitor/admin hybrid)
        'national_id',
        'phone',
        'profile_photo',
        'id_scan',
    ];

    /*
    |--------------------------------------------------------------------------
    | Hidden Fields
    |--------------------------------------------------------------------------
    */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /*
    |--------------------------------------------------------------------------
    | Attribute Casting
    |--------------------------------------------------------------------------
    */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * User belongs to a facility (IMPORTANT for admin scoping)
     */
    public function facility(): BelongsTo
    {
        return $this->belongsTo(Facility::class);
    }

    /**
     * Optional: linked visitor profile
     */
    public function visitor(): HasOne
    {
        return $this->hasOne(Visitor::class);
    }

    /**
     * Visits (only if user is acting as visitor)
     */
    public function visits(): HasMany
    {
        return $this->hasMany(Visit::class, 'visitor_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Helper Methods (VERY IMPORTANT)
    |--------------------------------------------------------------------------
    */

    /**
     * Check if user has a facility assigned
     */
    public function hasFacility(): bool
    {
        return !is_null($this->facility_id);
    }

    /**
     * Get user's facility safely
     */
    public function getFacilityNameAttribute(): string
    {
        return $this->facility->name ?? 'N/A';
    }

    /**
     * Check if user is super admin
     */
    public function isSuperAdmin(): bool
    {
        return $this->hasRole('super-admin');
    }

    /**
     * Check if user is normal admin
     */
    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }
}