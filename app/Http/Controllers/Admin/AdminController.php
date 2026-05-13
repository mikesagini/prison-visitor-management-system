<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\Visit;
use App\Models\Visitor;
use App\Models\Prisoner;
use App\Models\PrisonerLog;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest:admin')->only(['showLogin', 'login']);
        $this->middleware('auth:admin')->except(['showLogin', 'login']);
    }

    /**
     * LOGIN PAGE
     */
    public function showLogin()
    {
        return view('admin.login');
    }

    /**
     * LOGIN ACTION
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::guard('admin')->attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard');
        }

        return back()->with('error', 'Invalid credentials')->withInput();
    }

    /**
     * LOGOUT
     */
    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    /**
     * DASHBOARD (CONTROL CENTER VERSION)
     */
    public function dashboard()
    {
        // ✅ AUTO-EXPIRE OLD VISITS
        $this->expireOldVisits();

        // ======================
        // VISITOR STATS
        // ======================
        $totalVisitors = Visitor::count();

        // ======================
        // PRISONER STATS
        // ======================
        $totalPrisoners = Prisoner::count();
        $activePrisoners = Prisoner::where('status', 'active')->count();
        $releasedPrisoners = Prisoner::where('status', 'released')->count();

        // ======================
        // VISIT STATS
        // ======================
        $pendingVisits   = Visit::where('status', Visit::STATUS_PENDING)->count();
        $approvedVisits  = Visit::where('status', Visit::STATUS_APPROVED)->count();
        $rejectedVisits  = Visit::where('status', Visit::STATUS_REJECTED)->count();
        $cancelledVisits = Visit::where('status', Visit::STATUS_CANCELLED)->count();
        $expiredVisits   = Visit::where('status', Visit::STATUS_EXPIRED)->count();

        // ======================
        // RECENT ACTIVITY
        // ======================
        $recentLogs = PrisonerLog::with('prisoner')
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'totalVisitors',
            'totalPrisoners',
            'activePrisoners',
            'releasedPrisoners',
            'pendingVisits',
            'approvedVisits',
            'rejectedVisits',
            'cancelledVisits',
            'expiredVisits',
            'recentLogs'
        ));
    }

    /**
     * DASHBOARD DATA FOR AJAX (LIVE STATS)
     */
    public function dashboardData()
    {
        // ✅ AUTO-EXPIRE OLD VISITS
        $this->expireOldVisits();

        $overview = [
            Visitor::count(),
            Prisoner::count(),
            Prisoner::where('status', 'active')->count(),
            Prisoner::where('status', 'released')->count(),
        ];

        $visits = [
            Visit::where('status', Visit::STATUS_PENDING)->count(),
            Visit::where('status', Visit::STATUS_APPROVED)->count(),
            Visit::where('status', Visit::STATUS_REJECTED)->count(),
            Visit::where('status', Visit::STATUS_CANCELLED)->count(),
            Visit::where('status', Visit::STATUS_EXPIRED)->count(), // ✅ NEW
        ];

        $recentLogs = PrisonerLog::with('prisoner')
            ->latest()
            ->take(10)
            ->get();

        return response()->json([
            'overview' => $overview,
            'visits' => $visits,
            'recentLogs' => $recentLogs,
        ]);
    }

    /**
     * ✅ AUTO EXPIRE OLD VISITS (CORE LOGIC)
     */
    private function expireOldVisits()
    {
        Visit::whereIn('status', [
                Visit::STATUS_PENDING,
                Visit::STATUS_APPROVED
            ])
            ->where(function ($query) {
                // Handles BOTH scheduled_at and rescheduled_at properly
                $query->whereNotNull('rescheduled_at')
                      ->where('rescheduled_at', '<', now())
                      ->orWhere(function ($q) {
                          $q->whereNull('rescheduled_at')
                            ->where('scheduled_at', '<', now());
                      });
            })
            ->update(['status' => Visit::STATUS_EXPIRED]);
    }
}