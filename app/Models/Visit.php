<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Models\VisitStatistic;
use Illuminate\Support\Facades\DB;

class Visit extends Model
{
    use HasFactory;

    protected $fillable = [
        'visitor_id',
        'prisoner_id',
        'facility_id',
        'scheduled_at',
        'rescheduled_at',
        'status',
        'admin_comment',
        'new_requested_at',
        'reschedule_requested_at',
        'cancel_reason',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'rescheduled_at' => 'datetime',
        'new_requested_at' => 'datetime',
        'reschedule_requested_at' => 'datetime',
    ];

    protected $appends = ['effective_scheduled_at'];

    /*--------------------------------------------------------------------------
    | Status Constants
    |--------------------------------------------------------------------------*/
    public const STATUS_PENDING              = 'pending';
    public const STATUS_APPROVED             = 'approved';
    public const STATUS_REJECTED             = 'rejected';
    public const STATUS_CANCELLED            = 'cancelled';
    public const STATUS_RESCHEDULE_REQUESTED = 'reschedule_requested';
    public const STATUS_COMPLETED            = 'completed';
    public const STATUS_EXPIRED              = 'expired';

    public static function allStatuses(): array
    {
        return [
            self::STATUS_PENDING,
            self::STATUS_APPROVED,
            self::STATUS_REJECTED,
            self::STATUS_CANCELLED,
            self::STATUS_RESCHEDULE_REQUESTED,
            self::STATUS_COMPLETED,
            self::STATUS_EXPIRED,
        ];
    }

    /*--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------*/
    public function visitor()
    {
        return $this->belongsTo(Visitor::class, 'visitor_id');
    }

    public function prisoner()
    {
        return $this->belongsTo(Prisoner::class, 'prisoner_id');
    }

    public function facility()
    {
        return $this->belongsTo(Facility::class, 'facility_id');
    }

    /*--------------------------------------------------------------------------
    | Effective Schedule
    |--------------------------------------------------------------------------*/
    public function getEffectiveScheduledAtAttribute(): Carbon
    {
        return $this->rescheduled_at ?? $this->scheduled_at ?? now();
    }

    /*--------------------------------------------------------------------------
    | Status Helpers
    |--------------------------------------------------------------------------*/
    public function isPending(): bool { return $this->status === self::STATUS_PENDING; }
    public function isApproved(): bool { return $this->status === self::STATUS_APPROVED; }
    public function isRejected(): bool { return $this->status === self::STATUS_REJECTED; }
    public function isCancelled(): bool { return $this->status === self::STATUS_CANCELLED; }
    public function isCompleted(): bool { return $this->status === self::STATUS_COMPLETED; }
    public function isRescheduleRequested(): bool { return $this->status === self::STATUS_RESCHEDULE_REQUESTED; }
    public function isExpired(): bool { return $this->status === self::STATUS_EXPIRED; }

    /*--------------------------------------------------------------------------
    | Time Helpers
    |--------------------------------------------------------------------------*/
    public function isUpcoming(): bool { return $this->effective_scheduled_at->isFuture(); }
    public function isPast(): bool { return $this->effective_scheduled_at->isPast(); }
    public function hoursUntilVisit(): int { return now()->diffInHours($this->effective_scheduled_at, false); }

    /*--------------------------------------------------------------------------
    | Business Rules (UPDATED)
    |--------------------------------------------------------------------------*/
    public function canBeCancelled(): bool
    {
        return in_array($this->status, [self::STATUS_PENDING, self::STATUS_APPROVED])
            && !$this->isExpired() // ✅ BLOCK expired
            && $this->isUpcoming()
            && $this->hoursUntilVisit() >= 24;
    }

    public function canRequestReschedule(): bool
    {
        return in_array($this->status, [self::STATUS_PENDING, self::STATUS_APPROVED])
            && !$this->isExpired() // ✅ CRITICAL: prevent rescheduling expired visits
            && $this->isUpcoming()
            && $this->hoursUntilVisit() >= 24;
    }

    public function canBeRescheduled(): bool
    {
        return $this->canRequestReschedule();
    }

    /*--------------------------------------------------------------------------
    | Expiry Logic
    |--------------------------------------------------------------------------*/
    public function shouldExpire(): bool
    {
        return in_array($this->status, [
                self::STATUS_PENDING,
                self::STATUS_APPROVED
            ]) && $this->isPast();
    }

    /*--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------*/
    public function scopeActive($query)
    {
        return $query->whereIn('status', [
            self::STATUS_PENDING,
            self::STATUS_APPROVED
        ]);
    }

    public function scopeToday($query)
    {
        return $query->whereDate('scheduled_at', now()->toDateString());
    }

    /*--------------------------------------------------------------------------
    | UI Helpers
    |--------------------------------------------------------------------------*/
    public function statusLabel(): string
    {
        return ucfirst(str_replace('_', ' ', $this->status));
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'bg-yellow-100 text-yellow-700',
            self::STATUS_APPROVED => 'bg-blue-100 text-blue-700',
            self::STATUS_REJECTED => 'bg-red-100 text-red-700',
            self::STATUS_CANCELLED => 'bg-gray-300 text-gray-800',
            self::STATUS_RESCHEDULE_REQUESTED => 'bg-indigo-100 text-indigo-700',
            self::STATUS_COMPLETED => 'bg-green-200 text-green-800',
            self::STATUS_EXPIRED => 'bg-red-200 text-red-900',
            default => 'bg-gray-200 text-gray-700',
        };
    }

    /*--------------------------------------------------------------------------
    | Model Hooks for visit_statistics
    |--------------------------------------------------------------------------*/
    protected static function booted()
    {
        static::created(function ($visit) {
            self::updateStatistics($visit->visitor_id);
        });

        static::updated(function ($visit) {
            self::updateStatistics($visit->visitor_id);
        });

        static::deleted(function ($visit) {
            self::updateStatistics($visit->visitor_id);
        });
    }

    private static function updateStatistics(int $visitorId)
    {
        $counts = self::where('visitor_id', $visitorId)
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        VisitStatistic::updateOrCreate(
            ['visitor_id' => $visitorId],
            [
                'pending' => $counts[self::STATUS_PENDING] ?? 0,
                'approved' => $counts[self::STATUS_APPROVED] ?? 0,
                'reschedule_requested' => $counts[self::STATUS_RESCHEDULE_REQUESTED] ?? 0,
                'completed' => $counts[self::STATUS_COMPLETED] ?? 0,
                'cancelled' => $counts[self::STATUS_CANCELLED] ?? 0,
                'rejected' => $counts[self::STATUS_REJECTED] ?? 0,
            ]
        );
    }
}