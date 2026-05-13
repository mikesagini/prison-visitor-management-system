<?php

namespace App\Services;

use App\Models\Visit;
use App\Models\Visitor;
use App\Models\Prisoner;
use App\Models\ActivityLog;
use App\Events\DashboardUpdated;

class DashboardService
{
    public function getData(): array
    {
        return [
            'overview' => [
                Visitor::count(),
                Prisoner::count(),
                Prisoner::where('status', 'active')->count(),
                Prisoner::where('status', 'released')->count(),
            ],

            'visits' => [
                Visit::where('status', 'pending')->count(),
                Visit::where('status', 'approved')->count(),
                Visit::where('status', 'rejected')->count(),
                Visit::where('status', 'cancelled')->count(),
                Visit::where('status', 'expired')->count(),
            ],

            'recentLogs' => ActivityLog::latest()->take(10)->get(),
        ];
    }

    public function broadcast(): void
    {
        event(new DashboardUpdated($this->getData()));
    }
}