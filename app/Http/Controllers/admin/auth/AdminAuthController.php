<?php

namespace App\Http\Controllers\admin\auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\ChangePasswordRequest;
use App\Http\Requests\LoginRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Password;

class AdminAuthController extends Controller
{
    public function loginShow()
    {
        return view('admin.auth.login');
    }

    public function login(LoginRequest $request)
    {
        $credentials = $request->only('username', 'password');
        $remember = $request->has('remember');

        if (preg_match('/@/', $credentials['username'])) {
            $credentials = [
                'email' => $credentials['username'],
                'password' => $credentials['password'],
            ];
        } else {
            $credentials = [
                'mobile_no' => $credentials['username'],
                'password' => $credentials['password'],
            ];
        }

        // Attempt login with credentials
        if (Auth::attempt($credentials, $remember)) {
            $user = Auth::user();
            if ($user->is_admin) {

                // NOTE: This is a temporary solution. These commands should be removed when a cron job is registered on the live server.
                \Artisan::call('access-code:update-status');
                \Artisan::call('subscriptions:update-status');

                return redirect()->route('dashboard');
            } else {
                Auth::logout();
                return redirect()->route('admin.login')->withErrors('You are not an admin');
            }
        }
        return redirect()->route('admin.login')->withErrors('Login details are incorrect');
    }

    public function registerShow()
    {
        return view('admin.auth.register');
    }
    public function resetPasswordShow()
    {
        return view('admin.auth.varify');
    }
    // Send Link via mail for Email verification
    public function resetPasswordMail(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->Flogfirst();

        if (!$user) {
            return back()->with('error', 'Email is not registered.');
        }

        // Using Laravel's default password broker to send reset link
        $status = Password::sendResetLink($request->only('email'));

        return $status === Password::RESET_LINK_SENT
        ? redirect()->route('admin.login')->with('status', 'Password reset link has been sent to your email.')
        : redirect()->route('admin.login')->withErrors(['email' => 'Failed to send reset link. Please try again later.']);
    }

    // Send OTP via SMS for mobile number verification (Dummy)
    public function resetPasswordOtp(Request $request)
    {
        $request->validate(['mobile' => 'required|digits:10']);

        $user = User::where('mobile', $request->mobile)->first();

        if (!$user) {
            return back()->with('error', 'Mobile number does not registered.');
        }

        // Generate OTP
        $otp = rand(100000, 999999);
        $user->otp = $otp;
        $user->otp_expires_at = now()->addMinutes(10); // OTP expires in 10 minutes
        $user->save();

        // Here, implement SMS sending logic via a thired party service

        return back()->with('status', 'OTP has been sent to your mobile number.');
    }

    public function changePassword(ChangePasswordRequest $request)
    {
        // Validate the request
        $request->validate([
            'password' => 'required', // Current password
            'newpassword' => 'required|min:8|confirmed', // New password with confirmation
        ]);

        // Get the currently authenticated user
        $user = Auth::user();

        // Verify the current password
        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors(['password' => 'The current password is incorrect.']);
        }

        // Check if the new password is the same as the old password
        if (Hash::check($request->newpassword, $user->password)) {
            return back()->withErrors(['newpassword' => 'The new password cannot be the same as the current password.']);
        }

        // Update the user's password
        $user->password = Hash::make($request->newpassword);
        $user->save();

        // Return success response
        return back()->with('status', 'Password successfully changed!');
    }

    public function logout()
    {
        Auth::logout();

        return redirect()->route('admin.login');
    }

}
