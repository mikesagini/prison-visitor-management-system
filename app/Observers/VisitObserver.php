<?php

namespace App\Observers;

use App\Models\Visit;
use App\Models\VisitStatistic;

class VisitObserver
{
    public function saved(Visit $visit): void
    {
        $this->updateStats($visit->visitor_id);
    }

    public function deleted(Visit $visit): void
    {
        $this->updateStats($visit->visitor_id);
    }

    private function updateStats(int $visitorId): void
    {
        $counts = Visit::where('visitor_id', $visitorId)
            ->selectRaw('
                SUM(status = "pending") as pending,
                SUM(status = "approved") as approved,
                SUM(status = "reschedule_requested") as reschedule_requested,
                SUM(status = "completed") as completed,
                SUM(status = "cancelled") as cancelled,
                SUM(status = "rejected") as rejected
            ')
            ->first()
            ->toArray();

        VisitStatistic::updateOrCreate(
            ['visitor_id' => $visitorId],
            $counts
        );
    }
}