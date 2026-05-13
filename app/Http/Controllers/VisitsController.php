<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Visit;
use App\Models\Prisoner;
use App\Models\Visitor;

class VisitsController extends Controller
{
    /**
     * Display all visits for admin or visitor dashboard
     */
    public function index()
    {
        // Admin sees all visits
        if (Auth::guard('admin')->check()) {
            $visits = Visit::with(['visitor', 'prisoner.facility'])
                           ->orderBy('scheduled_at', 'desc')
                           ->get();

            return view('admin.visits.index', compact('visits'));
        }

        // Visitor sees only their visits
        if (Auth::guard('visitor')->check()) {
            $visitor = Auth::guard('visitor')->user();
            $visits = $visitor->visits()
                              ->with('prisoner.facility')
                              ->orderBy('scheduled_at', 'desc')
                              ->get();

            return view('visitor.visits', compact('visits'));
        }

        abort(403, 'Unauthorized');
    }

    /**
     * Approve a pending visit (Admin only)
     */
    public function approve($id)
    {
        if (!Auth::guard('admin')->check()) {
            abort(403, 'Only admin can approve visits');
        }

        $visit = Visit::findOrFail($id);

        if (!$visit->isPending()) {
            return back()->with('error', 'Only pending visits can be approved.');
        }

        $visit->update(['status' => Visit::STATUS_APPROVED]);

        return back()->with('success', 'Visit approved successfully.');
    }

    /**
     * Reject a pending visit (Admin only)
     */
    public function reject($id)
    {
        if (!Auth::guard('admin')->check()) {
            abort(403, 'Only admin can reject visits');
        }

        $visit = Visit::findOrFail($id);

        if (!$visit->isPending()) {
            return back()->with('error', 'Only pending visits can be rejected.');
        }

        $visit->update(['status' => Visit::STATUS_REJECTED]);

        return back()->with('success', 'Visit rejected successfully.');
    }

    /**
     * Cancel a visit (Visitor only)
     */
    public function cancelVisit($id)
    {
        if (!Auth::guard('visitor')->check()) {
            abort(403, 'Only visitors can cancel visits');
        }

        $visitor = Auth::guard('visitor')->user();

        $visit = Visit::where('id', $id)
                      ->where('visitor_id', $visitor->id)
                      ->where('status', Visit::STATUS_PENDING)
                      ->firstOrFail();

        // Optional: enforce 24-hour cancellation rule
        if ($visit->scheduled_at->diffInHours(now()) < 24) {
            return back()->withErrors([
                'scheduled_at' => 'Visits cannot be cancelled within 24 hours.'
            ]);
        }

        $visit->update(['status' => Visit::STATUS_CANCELLED]);

        return back()->with('success', 'Visit cancelled successfully.');
    }
}