<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Prisoner extends Model
{
    use HasFactory;

    /*
    |--------------------------------------------------------------------------
    | Mass Assignable
    |--------------------------------------------------------------------------
    */
    protected $fillable = [
        'name',
        'prisoner_number',
        'facility_id',
        'cell_block',
        'age',
        'gender',
        'status',
        'notes',
    ];

    /*
    |--------------------------------------------------------------------------
    | Attribute Casting
    |--------------------------------------------------------------------------
    */
    protected $casts = [
        'age' => 'integer',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * A prisoner belongs to a facility
     */
    public function facility(): BelongsTo
    {
        return $this->belongsTo(Facility::class);
    }

    /**
     * A prisoner can have many visits
     */
    public function visits(): HasMany
    {
        return $this->hasMany(Visit::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Status Constants (for consistency)
    |--------------------------------------------------------------------------
    */
    const STATUS_ACTIVE      = 'active';
    const STATUS_RELEASED    = 'released';
    const STATUS_TRANSFERRED = 'in transfer';

    /*
    |--------------------------------------------------------------------------
    | Helper Methods
    |--------------------------------------------------------------------------
    */

    /**
     * Check if prisoner is assigned to a facility
     */
    public function hasFacility(): bool
    {
        return !is_null($this->facility_id);
    }

    /**
     * Get formatted display name (useful in dropdowns)
     */
    public function getDisplayNameAttribute(): string
    {
        return "{$this->name} ({$this->prisoner_number})";
    }

    /**
     * Get human-readable status
     */
    public function getStatusLabelAttribute(): string
    {
        return ucfirst($this->status ?? self::STATUS_ACTIVE);
    }

    /**
     * Check if prisoner is active
     */
    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }
}