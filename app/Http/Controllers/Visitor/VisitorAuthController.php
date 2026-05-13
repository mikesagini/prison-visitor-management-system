<?php

namespace App\Http\Controllers\Visitor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Visitor;
use Illuminate\Support\Facades\Hash;

class VisitorAuthController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLogin()
    {
        return view('visitor.login');
    }

    /**
     * Show the registration form.
     */
    public function showRegister()
    {
        return view('visitor.register');
    }

    /**
     * Handle the login request.
     */
    public function login(Request $request)
    {
        // Validate input data
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Attempt to authenticate the visitor
        if (Auth::guard('visitor')->attempt(
            $request->only('email', 'password'),
            $request->boolean('remember') // ✅ safer boolean handling
        )) {
            $request->session()->regenerate();

            return redirect()->intended(route('visitor.dashboard'));
        }

        // Authentication failed
        return back()
            ->withErrors(['email' => 'Invalid credentials'])
            ->onlyInput('email');
    }

    /**
     * Handle the registration request.
     */
    public function register(Request $request)
    {
        // Validate input data
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:visitors,email'],
            'phone' => ['required', 'string', 'max:20'],
            'password' => ['required', 'string', 'confirmed', 'min:8'],
        ]);

        // Create visitor
        $visitor = Visitor::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
        ]);

        // Auto login after registration
        Auth::guard('visitor')->login($visitor);

        return redirect()
            ->route('visitor.dashboard')
            ->with('success', 'Registration successful! Welcome.');
    }

    /**
     * Handle the logout request.
     */
    public function logout(Request $request)
    {
        Auth::guard('visitor')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('visitor.login');
    }
}