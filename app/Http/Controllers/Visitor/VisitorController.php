<?php

namespace App\Http\Controllers\Visitor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Visit;
use App\Models\VisitStatistic;
use App\Models\Prisoner;
use Carbon\Carbon; // ✅ added

class VisitorController extends Controller
{
    private const MAX_VISITS_PER_SLOT = 10;
    private const DEFAULT_FACILITY_ID = 7; // Kamiti

    /**
     * Boot visitor + sync data
     */
    private function bootVisitor()
    {
        $visitor = Auth::guard('visitor')->user();

        $visitor = $this->assignFacility($visitor, true);
        $this->updateCompletedVisits($visitor);
        $this->expirePendingVisits($visitor);
        $this->updateVisitorStatistics($visitor->id);

        return $visitor;
    }

    /**
     * Assign facility if missing
     */
    private function assignFacility($visitor, $autoAssign = false)
    {
        if ($autoAssign && empty($visitor->facility_id)) {
            $visitor->facility_id = self::DEFAULT_FACILITY_ID;
            $visitor->save();
        }

        return $visitor;
    }

    /**
     * Dashboard
     */
    public function dashboard(Request $request)
    {
        $visitor = $this->bootVisitor();

        $visits = $visitor->visits()
            ->with(['prisoner:id,name', 'facility:id,name'])
            ->latest('scheduled_at')
            ->get();

        $statistics = VisitStatistic::firstOrCreate(
            ['visitor_id' => $visitor->id],
            [
                'pending' => 0,
                'approved' => 0,
                'reschedule_requested' => 0,
                'completed' => 0,
                'cancelled' => 0,
                'rejected' => 0,
                'expired' => 0
            ]
        );

        $trendLabels = collect(range(6, 0))
            ->map(fn($i) => now()->subDays($i)->format('D'))
            ->toArray();

        $trendData = collect(range(6, 0))
            ->map(fn($i) => $visitor->visits()
                ->whereDate('scheduled_at', now()->subDays($i)->toDateString())
                ->whereIn('status', ['approved', 'completed'])
                ->count()
            )
            ->toArray();

        return view('visitor.dashboard', compact(
            'visitor',
            'visits',
            'statistics',
            'trendLabels',
            'trendData'
        ));
    }

    /**
     * Visit History
     */
    public function visitHistory()
    {
        $visitor = $this->bootVisitor();

        $visits = $visitor->visits()
            ->with(['prisoner:id,name', 'facility:id,name'])
            ->latest('scheduled_at')
            ->paginate(10);

        $statistics = VisitStatistic::firstOrCreate(['visitor_id' => $visitor->id]);

        $statusCountsRaw = Visit::where('visitor_id', $visitor->id)
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        $statusCounts = [
            'Pending' => $statusCountsRaw['pending'] ?? 0,
            'Approved' => $statusCountsRaw['approved'] ?? 0,
            'Reschedule Requests' => $statusCountsRaw['reschedule_requested'] ?? 0,
            'Completed' => $statusCountsRaw['completed'] ?? 0,
            'Expired' => $statusCountsRaw['expired'] ?? 0,
            'Cancelled / Rejected' =>
                ($statusCountsRaw['cancelled'] ?? 0) + ($statusCountsRaw['rejected'] ?? 0),
        ];

        $trendLabels = collect(range(6, 0))
            ->map(fn($i) => now()->subDays($i)->format('D'))
            ->toArray();

        $trendData = collect(range(6, 0))
            ->map(fn($i) => $visitor->visits()
                ->whereDate('scheduled_at', now()->subDays($i)->toDateString())
                ->whereIn('status', ['approved', 'completed'])
                ->count()
            )
            ->toArray();

        return view('visitor.visit_history', compact(
            'visitor',
            'visits',
            'statistics',
            'trendLabels',
            'trendData',
            'statusCounts'
        ));
    }

    /**
     * My Visits
     */
    public function myVisits()
    {
        $visitor = $this->bootVisitor();

        $visits = $visitor->visits()
            ->with(['prisoner:id,name', 'facility:id,name'])
            ->latest('scheduled_at')
            ->paginate(10);

        $statistics = VisitStatistic::firstOrCreate(['visitor_id' => $visitor->id]);

        $statusCountsRaw = Visit::where('visitor_id', $visitor->id)
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        $statusCounts = [
            'Pending' => $statusCountsRaw['pending'] ?? 0,
            'Approved' => $statusCountsRaw['approved'] ?? 0,
            'Reschedule Requests' => $statusCountsRaw['reschedule_requested'] ?? 0,
            'Completed' => $statusCountsRaw['completed'] ?? 0,
            'Expired' => $statusCountsRaw['expired'] ?? 0,
            'Cancelled / Rejected' =>
                ($statusCountsRaw['cancelled'] ?? 0) + ($statusCountsRaw['rejected'] ?? 0),
        ];

        return view('visitor.my_visits', compact(
            'visitor',
            'visits',
            'statistics',
            'statusCounts'
        ));
    }

    /**
     * Expire pending visits
     */
    private function expirePendingVisits($visitor)
    {
        $updated = Visit::where('visitor_id', $visitor->id)
            ->where('status', Visit::STATUS_PENDING)
            ->where('scheduled_at', '<', now())
            ->update(['status' => 'expired']);

        if ($updated) {
            $this->updateVisitorStatistics($visitor->id);
        }
    }

    /**
     * Auto-complete visits
     */
    private function updateCompletedVisits($visitor)
    {
        $updated = Visit::where('visitor_id', $visitor->id)
            ->where('status', Visit::STATUS_APPROVED)
            ->where('scheduled_at', '<', now())
            ->update(['status' => Visit::STATUS_COMPLETED]);

        if ($updated) {
            $this->updateVisitorStatistics($visitor->id);
        }
    }

    /**
     * Update visitor statistics (FIXED with expired)
     */
    private function updateVisitorStatistics($visitorId)
    {
        VisitStatistic::updateOrCreate(
            ['visitor_id' => $visitorId],
            [
                'pending' => Visit::where('visitor_id', $visitorId)->where('status', 'pending')->count(),
                'approved' => Visit::where('visitor_id', $visitorId)->where('status', 'approved')->count(),
                'reschedule_requested' => Visit::where('visitor_id', $visitorId)->where('status', 'reschedule_requested')->count(),
                'completed' => Visit::where('visitor_id', $visitorId)->where('status', 'completed')->count(),
                'cancelled' => Visit::where('visitor_id', $visitorId)->where('status', 'cancelled')->count(),
                'rejected' => Visit::where('visitor_id', $visitorId)->where('status', 'rejected')->count(),
                'expired' => Visit::where('visitor_id', $visitorId)
                    ->where('status', 'expired')
                    ->count(),
            ]
        );
    }

    /**
     * Show Book Visit Page
     */
    public function bookVisit()
    {
        $visitor = $this->bootVisitor();

        $prisoners = Prisoner::select('id', 'name')->get();

        return view('visitor.book_visit', compact('visitor', 'prisoners'));
    }

    /**
     * Store Visit
     */
    public function storeVisit(Request $request)
    {
        $visitor = $this->bootVisitor();

        $validated = $request->validate([
            'prisoner_id' => ['required', 'exists:prisoners,id'],
            'visit_date' => ['required', 'date', 'after_or_equal:today'],
            'visit_time' => ['required'],
        ]);

        $scheduledAt = Carbon::parse(
            $validated['visit_date'] . ' ' . $validated['visit_time']
        );

        $existingCount = Visit::where('facility_id', $visitor->facility_id)
            ->where('scheduled_at', $scheduledAt)
            ->count();

        if ($existingCount >= self::MAX_VISITS_PER_SLOT) {
            return back()->withErrors([
                'visit_time' => 'This time slot is fully booked. Please choose another time.'
            ])->withInput();
        }

        Visit::create([
            'visitor_id' => $visitor->id,
            'prisoner_id' => $validated['prisoner_id'],
            'facility_id' => $visitor->facility_id,
            'scheduled_at' => $scheduledAt,
            'status' => Visit::STATUS_PENDING,
        ]);

        $this->updateVisitorStatistics($visitor->id);

        return redirect()
            ->route('visitor.visits')
            ->with('success', 'Visit booked successfully and is pending approval.');
    }
}