<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Models\Cart;
use App\Models\OtpSession;
use App\Models\User;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
     */

    use AuthenticatesUsers;

    // protected $redirectTo = '/home';

    // public $data = [];
    public function index()
    {
        return view('auth.login-new');
    }
    public function loginSubmit(Request $request)
    {
        $credentials = $request->only('username', 'password');
        $emailPattern = '/^(.+)@(.+)\.(com|in|org|info)$/i';
        $mobilePattern = '/^\d{10}$/';

        // Check if username is email or mobile number
        if (preg_match($emailPattern, $credentials['username'])) {
            $field = 'email';
            $value = $credentials['username'];
        } elseif (preg_match($mobilePattern, $credentials['username'])) {
            $field = 'mobile_no';
            $value = $credentials['username'];
        } else {
            return redirect()->route('login')->with(['error' => 'The username must be a valid Email or Mobile Number.']);
        }
        $remember = $request->has('remember');

        // Now try to authenticate the user without logging them in yet
        if (Auth::validate([$field => $value, 'password' => $credentials['password']])) {

            // User exists and credentials are correct
            $user = User::where($field, $value)->first();
            if (!$user) {
                return redirect()->route('login')->with(['error' => 'User not found.Please enter valid Email or Mobile Number.']);
            }

            if ($user->is_email_verified == 0 && preg_match($emailPattern, $value)) {
                // Email not verified: Generate OTP and redirect to verification page
                $otpSession = OtpSession::where('session_id', $user->id)->first();
                if (!$otpSession) {
                    $otpSession = new OtpSession;
                    $otpSession->session_id = $user->id;
                }

                $otp = rand(100000, 999999);
                session(['otp_value' => $otp, 'id' => $user->id]);
                $otpSession->otp = $otp;
                $otpSession->mobile_email = $user->email;
                $otpSession->expire_at = now()->addMinutes(10);
                $otpSession->save();

                return view("auth.email-verify", ['data' => $user->email]);
            } else if ($user->is_mobile_verified == 0 && preg_match($mobilePattern, $value)) {
                $otpSession = OtpSession::where('session_id', $user->id)->first();
                if (!$otpSession) {
                    $otpSession = new OtpSession;
                    $otpSession->session_id = $user->id;
                }

                $otp = rand(100000, 999999);
                session(['otp_value' => $otp, 'id' => $user->id]);
                $otpSession->otp = $otp;
                $otpSession->mobile_email = $user->email;
                $otpSession->expire_at = now()->addMinutes(10);
                $otpSession->save();

                return view("auth.mobile-verify", ['data' => $user->mobile_no]);
            } else {
                // If email is already verified, log the user in
                Auth::login($user);
                $this->mergeCartWithLoggedInUser($request->guest_user_id);
                if ($request->has('remember')) {
                    // Store username/email and encrypted password in cookies
                    $minutes = 43200; // Cookie expiration time (30 days)
                    Cookie::queue('remember_username', $value, $minutes);
                    Cookie::queue('remember_password', encrypt($credentials['password']), $minutes); // Encrypt the password
                } else {
                    // Clear cookies if "Remember Me" is not checked
                    Cookie::queue(Cookie::forget('remember_username'));
                    Cookie::queue(Cookie::forget('remember_password'));
                }
                if (session()->has('cart_data')) {
                    return redirect()->route('cart');
                }
                $userRole = getUserRoles(Auth::id());
                if ($userRole == 'school_admin') {
                    return redirect()->route('sp.dashboard')->with(['success' => 'Login Successfully']);
                }
                if ($userRole == 'super_admin') {
                    return redirect()->route('dashboard')->with(['success' => 'Login Successfully']);
                }
                // return redirect()->route('dashboard');
                return redirect('home')->with(['success' => 'Login Successfully']);
            }
        }

        // If credentials are incorrect, return error
        return redirect()->route('login')->with(['error' => 'Login details are incorrect']);
    }

    public function loginEmailverifyCheck(Request $request)
    {
        $data = $request->id;
        $otp = implode('', $request->otp); // Concatenate the OTP array into a single string

        $attempt = OtpSession::where('mobile_email', $data)
            ->where('otp_verified', 0)
            ->where('otp', $otp)
            ->where('expire_at', '>', now())
            ->orderBy('created_at', 'desc')
            ->first();
        if ($attempt == null) {
            $error = 'Please enter a valid OTP or your OTP has expired.';
            return view("auth.email-verify", ['data' => $data, 'error' => $error]);
        }
        // Mark email as verified
        User::where('email', $data)
            ->update(['is_email_verified' => 1]);

        // Log the user in
        $user = User::where('email', $data)->first();
        Auth::login($user);

        return redirect("/home")->with('success', 'Login Successfully');
    }

    public function loginOtp()
    {
        return view('auth.login_otp');
    }

    public function loginOtpFill(Request $request)
    {
        $userId = $request->id ?? $request->userId;
        $otp = OtpSession::where('mobile_email', $userId)->where('expire_at', '>', now())->first();
        if ($otp) {
            return view('auth.login_otp_fill', ['userId' => $userId, 'activeTab' => 'Otp', 'otp' => $otp->otp]);
        }


        $isEmail = preg_match('/^(.+)@(.+)\.(com|in|org|info)$/i', $userId);
        $user = $isEmail ? User::where('email', $userId)->first() : User::where('mobile_no', $userId)->first();


        if (!$user) {
            return back()->with('error', 'Email/Mobile Number does not registered.');
        }
        if (!$otp) {
            $otpSession = OtpSession::where('session_id', $user->id)
                ->where('expire_at', '>', now())
                ->first();
            if (!$otpSession) {
                $otpSession = new OtpSession;
                $otpSession->session_id = $user->id;
            }
            $otp = random_int(100000, 999999);
            session(['otp_value' => $otp, 'id' => $userId]);
            $otpSession->otp = $otp;
            $otpSession->mobile_email = $isEmail ? $user->email : $user->mobile_no;
            $otpSession->expire_at = now()->addMinutes(10);
            $otpSession->save();
            if ($otpSession) {
                $msg = 'OTP sent successfully.';
                return view('auth.login_otp_fill', ['userId' => $userId, 'activeTab' => 'Otp', 'msg' => $msg]);
            }
        } else {
            return back()->with('error', 'Failed to generate OTP. Please try again.');
        }
    }

    public function resendOtp(Request $request)
    {
        $mobileEmail = $request->input('mobile_email');
        $attempt = OtpSession::where('mobile_email', $mobileEmail)->first();

        if (now()->isAfter($attempt->expire_at)) {
            $newOtp = rand(100000, 999999);
            session(['otp_value' => $newOtp]);
            DB::table('otp_sessions')
                ->where('mobile_email', $mobileEmail)
                ->update(['otp' => $newOtp, 'updated_at' => now()]);

            return back()->with('success', 'OTP resent successfully.');
        } else {
            return back()->with('info', 'OTP is still valid. Please check your messages.');
        }
    }

    public function loginOtpCheck(Request $request)
    {
        $userId = $request->id;
        $otpArray = $request->input('otp');

        $otp = implode('', $otpArray);
        $attempt = OtpSession::where('mobile_email', $userId)->where('otp', $otp)->first();

        if ($attempt && now()->isBefore($attempt->expire_at)) {
            $attempt->otp_verified = 1;
            $attempt->update();
            $isEmail = preg_match('/^(.+)@(.+)\.(com|in|org|info)$/i', $userId);
            $user = $isEmail ? User::where('email', $userId)->first() : User::where('mobile_no', $userId)->first();
            Auth::login($user);
            return redirect()->route('user.dashboard')->with('success', 'Login Successfully');
        }
        return redirect()->route('login.otp.fill', ['userId' => $userId])
            ->with('error', 'Please enter a valid OTP or your OTP has expired.');
    }

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    public function logout()
    {
        Auth::logout();

        return redirect()->route('/')->with('success', 'You have successfully logged out.');
    }

    public function mergeCartWithLoggedInUser($guestUserId)
    {
        // Check if the user is logged in and if there are guest cart items
        if (auth()->check() && $guestUserId) {
            $userId = auth()->id();
            $guestCartItems = Cart::where('session_id', $guestUserId)->get();
            foreach ($guestCartItems as $item) {
                $item->update(['user_id' => $userId]);
            }
        }
    }
}
