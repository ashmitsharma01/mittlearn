<?php

namespace App\Http\Controllers\admin\auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends Controller
{
    public function loginShow()
    {
        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');
        $remember = $request->has('remember');

        if (Auth::attempt($credentials, $remember)) {
            if (Auth::user()->is_admin) {
                return redirect()->route('admin.dashboard');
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
    public function changePassword(Request $request)
    {
        // Validate the request
        $request->validate([
            'password' => 'required', // Current password
            'newpassword' => 'required|min:8|confirmed', // New password (and confirmed)
        ]);

        // Get the current logged-in user
        $user = Auth::user();

        // Check if the current password is correct
        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors(['password' => 'Current password is incorrect']);
        }

        // Update the user's password
        $user->password = Hash::make($request->newpassword);
        $user->save();

        // Return success response or redirect
        return back()->with('status', 'Password successfully changed!');
    }
    public function logout()
    {
        Auth::logout();
        return redirect()->route('admin.login');
    }
}
