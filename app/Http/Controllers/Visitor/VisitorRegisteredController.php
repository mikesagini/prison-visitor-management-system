<?php

namespace App\Http\Controllers\Visitor;

use App\Http\Controllers\Controller;
use App\Models\Visitor;
use App\Models\Facility;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class VisitorRegisteredController extends Controller
{
    /**
     * Show the registration form.
     */
    public function create()
    {
        return view('visitor.register');  // Make sure this view exists
    }

    /**
     * Handle the registration request.
     */
    public function store(Request $request)
    {
        // Validate input data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:visitors,email',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'required|string|max:15',
        ]);

        // Create the visitor
        $visitor = Visitor::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'password' => Hash::make($validated['password']),
        ]);

        // Automatically assign a facility (first available one)
        $facility = Facility::first();  // Or you can add your custom logic to pick the facility
        $visitor->facility_id = $facility ? $facility->id : null;  // Assign facility, or null if no facility
        $visitor->save();

        // Log the visitor in
        auth()->guard('visitor')->login($visitor);

        // Redirect to the dashboard
        return redirect()->route('visitor.dashboard');
    }
}