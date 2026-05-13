<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Visitor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisteredUserController extends Controller
{
    /**
     * Show visitor registration form
     */
    public function create()
    {
        return view('visitor.register');
    }

    /**
     * Store a new visitor
     */
    public function store(Request $request)
    {
        // Validate input including required phone
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:visitors,email',
            'phone' => 'required|string|max:20', // Phone is now required
            'password' => 'required|confirmed|min:6',
        ]);

        Visitor::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('visitor.login')->with('success', 'Registration successful. Please login.');
    }
}