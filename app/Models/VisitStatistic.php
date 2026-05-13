<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisitStatistic extends Model
{
    use HasFactory;

    protected $fillable = [
        'visitor_id',
        'pending',
        'approved',
        'reschedule_requested',
        'completed',
        'cancelled',
        'rejected',
    ];

    public function visitor()
    {
        return $this->belongsTo(Visitor::class);
    }
}