<?php

namespace App\Http\Controllers\Visitor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\Visitor;

class VisitorPasswordController extends Controller
{
    /**
     * Show forgot password form
     */
    public function showLinkRequestForm()
    {
        return view('visitor.auth.forgot-password');
    }

    /**
     * Send reset link via email
     */
    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:visitors,email',
        ]);

        $email = $request->email;

        // Generate secure token
        $token = Str::random(64);

        // Store token (hashed)
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $email],
            [
                'token' => Hash::make($token),
                'created_at' => Carbon::now()
            ]
        );

        // Create reset link
        $resetLink = route('visitor.password.reset', $token) . '?email=' . urlencode($email);

        // Send email (LOG mode will show in storage/logs/laravel.log)
        Mail::raw("Click to reset your password: $resetLink", function ($message) use ($email) {
            $message->to($email)
                    ->subject('Visitor Password Reset');
        });

        return back()->with('status', 'Reset link sent to your email.');
    }

    /**
     * Show reset form
     */
    public function showResetForm(Request $request, $token)
    {
        return view('visitor.auth.reset-password', [
            'token' => $token,
            'email' => $request->email
        ]);
    }

    /**
     * Handle password reset
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:visitors,email',
            'token' => 'required',
            'password' => 'required|confirmed|min:8',
        ]);

        // Fetch token record
        $record = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->first();

        if (!$record) {
            return back()->withErrors(['email' => 'Invalid reset request']);
        }

        // Check token validity
        if (!Hash::check($request->token, $record->token)) {
            return back()->withErrors(['email' => 'Invalid or expired token']);
        }

        // Check expiry (60 minutes)
        if (Carbon::parse($record->created_at)->addMinutes(60)->isPast()) {
            return back()->withErrors(['email' => 'Token has expired']);
        }

        // Update password
        Visitor::where('email', $request->email)
            ->update(['password' => Hash::make($request->password)]);

        // Delete token after use
        DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->delete();

        return redirect()->route('visitor.login')
            ->with('status', 'Password reset successful. You can now log in.');
    }
}