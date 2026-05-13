<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Visitor;
use App\Models\Facility;
use Illuminate\Http\Request;

class VisitorController extends Controller
{
    public function index(Request $request)
    {
        $query = Visitor::query();

        // 🔍 Search (name or email)
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        // 🏢 Facility Filter
        if ($request->facility_id) {
            $query->where('facility_id', $request->facility_id);
        }

        $visitors = $query->latest()->paginate(10);
        $facilities = Facility::all();

        return view('admin.visitors.index', compact('visitors', 'facilities'));
    }

    public function show($id)
    {
        $visitor = Visitor::findOrFail($id);
        return view('admin.visitors.show', compact('visitor'));
    }

    // ✏️ Edit page
    public function edit($id)
    {
        $visitor = Visitor::findOrFail($id);
        $facilities = Facility::all();

        return view('admin.visitors.edit', compact('visitor', 'facilities'));
    }

    // 💾 Update visitor
    public function update(Request $request, $id)
    {
        $visitor = Visitor::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'facility_id' => 'nullable|exists:facilities,id',
        ]);

        $visitor->update($request->all());

        return redirect()->route('admin.visitors.index')
            ->with('success', 'Visitor updated successfully.');
    }

    // 🗑️ Delete visitor
    public function destroy($id)
    {
        $visitor = Visitor::findOrFail($id);
        $visitor->delete();

        return redirect()->route('admin.visitors.index')
            ->with('success', 'Visitor deleted successfully.');
    }
}