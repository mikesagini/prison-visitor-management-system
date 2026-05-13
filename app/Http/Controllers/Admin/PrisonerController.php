<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Prisoner;
use App\Models\PrisonerLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class PrisonerController extends Controller
{
    public function index(Request $request)
    {
        $query = Prisoner::with('facility');

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('prisoner_number', 'like', "%{$request->search}%");
            });
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $prisoners = $query->latest()->paginate(10);

        return view('admin.prisoners.index', compact('prisoners'));
    }

    public function create()
    {
        return view('admin.prisoners.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'prisoner_number' => 'required|string|unique:prisoners,prisoner_number',
            'name'            => 'required|string|max:255',
            'cell_block'      => 'required|string|max:50',
            'notes'           => 'nullable|string',
            'status'          => 'required|in:active,released',
        ]);

        $validated['facility_id'] = Auth::guard('admin')->user()->facility_id ?? 7;

        $prisoner = Prisoner::create($validated);

        $this->log($prisoner->id, 'created', 'Prisoner record created');

        return redirect()->route('admin.prisoners.index')
                         ->with('success', 'Prisoner created successfully.');
    }

    public function show(Prisoner $prisoner)
    {
        $prisoner->load('facility');

        $logs = PrisonerLog::where('prisoner_id', $prisoner->id)
            ->latest()
            ->get();

        return view('admin.prisoners.show', compact('prisoner', 'logs'));
    }

    /**
     * 🚨 AUTO-LOCK: Block edit page for released prisoners
     */
    public function edit(Prisoner $prisoner)
    {
        if ($prisoner->status === 'released') {
            return redirect()
                ->route('admin.prisoners.show', $prisoner->id)
                ->with('error', 'Released prisoners cannot be edited.');
        }

        return view('admin.prisoners.edit', compact('prisoner'));
    }

    /**
     * 🚨 AUTO-LOCK: Prevent updates if released
     */
    public function update(Request $request, Prisoner $prisoner)
    {
        if ($prisoner->status === 'released') {
            return back()->with('error', 'Released prisoners cannot be modified.');
        }

        $validated = $request->validate([
            'prisoner_number' => 'required|string|unique:prisoners,prisoner_number,' . $prisoner->id,
            'name'            => 'required|string|max:255',
            'cell_block'      => 'required|string|max:50',
            'notes'           => 'nullable|string',
            'status'          => 'required|in:active,released',
        ]);

        $prisoner->update($validated);

        $this->log($prisoner->id, 'updated', 'Prisoner record updated');

        return redirect()
            ->route('admin.prisoners.show', $prisoner->id)
            ->with('success', 'Prisoner updated successfully.');
    }

    /**
     * 🚨 EXTRA SAFETY: Prevent deleting released prisoners (optional but safe)
     */
    public function destroy(Prisoner $prisoner)
    {
        if ($prisoner->status === 'released') {
            return back()->with('error', 'Released prisoners cannot be deleted.');
        }

        $this->log($prisoner->id, 'deleted', 'Prisoner record deleted');

        $prisoner->delete();

        return redirect()
            ->route('admin.prisoners.index')
            ->with('success', 'Prisoner deleted successfully.');
    }

    public function release(Prisoner $prisoner)
    {
        if ($prisoner->status === 'released') {
            return back()->with('error', 'Prisoner is already released.');
        }

        $prisoner->update([
            'status' => 'released'
        ]);

        $this->log($prisoner->id, 'released', 'Prisoner released from custody');

        return back()->with('success', 'Prisoner released successfully.');
    }

    private function log($prisonerId, $action, $description)
    {
        PrisonerLog::create([
            'prisoner_id' => $prisonerId,
            'admin_id'    => Auth::guard('admin')->id(),
            'action'      => $action,
            'description' => $description,
        ]);
    }
}