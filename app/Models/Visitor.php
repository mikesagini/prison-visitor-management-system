<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Visitor extends Authenticatable
{
    use HasFactory, Notifiable;

    /*
    |--------------------------------------------------------------------------
    | Mass Assignable Fields
    |--------------------------------------------------------------------------
    */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'facility_id', // required for facility filtering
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
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * A visitor can have many visits
     */
    public function visits(): HasMany
    {
        return $this->hasMany(Visit::class);
    }

    /**
     * A visitor belongs to a facility
     */
    public function facility(): BelongsTo
    {
        return $this->belongsTo(Facility::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Helper Methods
    |--------------------------------------------------------------------------
    */

    /**
     * Check if the visitor has an assigned facility
     */
    public function hasFacility(): bool
    {
        return !is_null($this->facility_id);
    }

    /**
     * Get upcoming visits
     */
    public function upcomingVisits()
    {
        return $this->visits()
                    ->where('scheduled_at', '>=', now())
                    ->orderBy('scheduled_at', 'asc');
    }

    /**
     * Get past visits
     */
    public function pastVisits()
    {
        return $this->visits()
                    ->where('scheduled_at', '<', now())
                    ->orderBy('scheduled_at', 'desc');
    }
}