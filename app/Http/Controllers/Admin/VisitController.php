<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Visit;
use App\Models\Visitor;
use App\Models\Prisoner;
use App\Models\ActivityLog;
use App\Events\DashboardUpdated;

class VisitController extends Controller
{
    public function index(Request $request)
    {
        $query = Visit::with(['visitor', 'prisoner']);

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->whereHas('visitor', fn($q2) =>
                    $q2->where('name', 'like', '%'.$request->search.'%')
                )->orWhereHas('prisoner', fn($q2) =>
                    $q2->where('name', 'like', '%'.$request->search.'%')
                );
            });
        }

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->filled('date')) {
            $query->whereDate('scheduled_at', $request->date);
        }

        $visits = $query->orderBy('scheduled_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('admin.visits.partials.table', compact('visits'))->render();
        }

        return view('admin.visits.index', compact('visits'));
    }

    public function show($id)
    {
        $visit = Visit::with(['visitor', 'prisoner'])->findOrFail($id);
        return view('admin.visits.show', compact('visit'));
    }

    /* =====================================================
        CORE ACTIONS (REAL-TIME ENABLED)
    ===================================================== */

    public function approve(Visit $visit)
    {
        if ($visit->isRescheduleRequested()) {
            return $this->approveReschedule($visit);
        }

        if ($visit->status !== Visit::STATUS_PENDING) {
            return redirect()->route('admin.visits.index')
                ->with('error', 'This visit has already been processed.');
        }

        $visit->update([
            'status' => Visit::STATUS_APPROVED
        ]);

        $this->broadcastDashboardUpdate();

        return redirect()->route('admin.visits.index')
            ->with('success', 'Visit approved successfully.');
    }

    public function reject(Visit $visit)
    {
        if ($visit->isRescheduleRequested()) {
            return $this->rejectReschedule($visit);
        }

        if ($visit->status !== Visit::STATUS_PENDING) {
            return redirect()->route('admin.visits.index')
                ->with('error', 'This visit has already been processed.');
        }

        $visit->update([
            'status' => Visit::STATUS_REJECTED
        ]);

        $this->broadcastDashboardUpdate();

        return redirect()->route('admin.visits.index')
            ->with('success', 'Visit rejected successfully.');
    }

    public function approveReschedule(Visit $visit)
    {
        if (!$visit->isRescheduleRequested()) {
            return redirect()->route('admin.visits.index')
                ->with('error', 'Invalid reschedule request.');
        }

        $visit->update([
            'scheduled_at' => $visit->new_requested_at,
            'rescheduled_at' => now(),
            'status' => Visit::STATUS_APPROVED,
            'new_requested_at' => null,
            'reschedule_requested_at' => null,
        ]);

        $this->broadcastDashboardUpdate();

        return redirect()->route('admin.visits.index')
            ->with('success', 'Reschedule approved successfully.');
    }

    public function rejectReschedule(Visit $visit)
    {
        if (!$visit->isRescheduleRequested()) {
            return redirect()->route('admin.visits.index')
                ->with('error', 'Invalid reschedule request.');
        }

        $visit->update([
            'status' => Visit::STATUS_APPROVED,
            'new_requested_at' => null,
            'reschedule_requested_at' => null,
        ]);

        $this->broadcastDashboardUpdate();

        return redirect()->route('admin.visits.index')
            ->with('success', 'Reschedule request rejected.');
    }

    /* =====================================================
        REAL-TIME BROADCAST CORE
    ===================================================== */

    private function broadcastDashboardUpdate()
    {
        $overview = [
            Visitor::count(),
            Prisoner::count(),
            Prisoner::where('status', 'active')->count(),
            Prisoner::where('status', 'released')->count(),
        ];

        $visits = [
            Visit::where('status', 'pending')->count(),
            Visit::where('status', 'approved')->count(),
            Visit::where('status', 'rejected')->count(),
            Visit::where('status', 'cancelled')->count(),
            Visit::where('status', 'expired')->count(),
        ];

        $recentLogs = ActivityLog::latest()->take(10)->get();

        event(new DashboardUpdated([
            'overview' => $overview,
            'visits' => $visits,
            'recentLogs' => $recentLogs
        ]));
    }
}