<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class RegisteredUserController extends Controller
{
    /**
     * Show registration page
     */
    public function create()
    {
        return view('auth.register');
    }

    /**
     * Handle visitor registration with secure file uploads
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required','string','max:255'],
            'email' => ['required','string','email','max:255','unique:users'],
            'national_id' => ['required','string','max:20','unique:users'],
            'phone' => ['required','string','max:15'],
            'password' => ['required','confirmed', Rules\Password::defaults()],
            'profile_photo' => ['required','image','mimes:jpeg,png','max:2048'], // 2MB
            'id_scan' => ['required','file','mimes:jpeg,png,pdf','max:4096'], // 4MB
        ]);

        // Handle uploads with unique filenames
        $profilePhotoPath = $request->file('profile_photo')->storeAs(
            'uploads/profile_photos',
            Str::uuid() . '.' . $request->file('profile_photo')->extension(),
            'public'
        );

        $idScanPath = $request->file('id_scan')->storeAs(
            'uploads/id_scans',
            Str::uuid() . '.' . $request->file('id_scan')->extension(),
            'public'
        );

        // Create visitor
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'national_id' => $request->national_id,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'profile_photo' => $profilePhotoPath,
            'id_scan' => $idScanPath,
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect()->route('visitor.dashboard');
    }
}