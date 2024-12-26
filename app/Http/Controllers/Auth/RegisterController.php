<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\OtpSession;
use App\Models\Role;
use App\Models\Schools;
use App\Models\StudentDetails;
use App\Models\User;
use App\Models\UserRole;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
     */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $data)
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);
    }

    public function index()
    {
        // $schools = Schools::where('is_verified_by_admin', 1)->get(['name', 'id']);
        $schools = Schools::get(['name', 'id']);
        return view("auth.register", ['schools' => $schools]);
    }
    protected function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'mobile' => 'required|min:11|numeric|unique:users,mobile_no',
            'email' => 'nullable|regex:/(.+)@(.+)\.(.+)/i|unique:users,email',
            'password' => 'min:8',
            'password_confirmation' => 'required_with:password|same:password|min:8',
            // 'terms_accepted' => 'required|accepted',
        ]);
        if (!$request->terms_accepted) {
            return redirect()->back()->with(['error' => 'You must accept the terms and conditions.']);
        }

        $userQuery = User::orderBy('id', 'DESC');
        if ($request->email) {
            $userQuery->where('email', $request->email);
        }
        if ($request->mobile) {
            $userQuery->where('mobile_no', $request->mobile);
        }
        if ($request->email && $request->mobile) {
            $userQuery->where('email', $request->email);
            $userQuery->orWhere('mobile_no', $request->mobile);
        }
        $user = $userQuery->first();

        if ($user) {
            if ($user->is_mobile_verified == 0) {

                $otpSession = OtpSession::where('session_id', $user->id)->first();
                if (!$otpSession) {
                    $otpSession = new OtpSession;
                    $otpSession->session_id = $user->id;
                }

                $otp = rand(100000, 999999);
                session(['otp_value' => $otp, 'id' => $user->mobile_no]);
                $otpSession->otp = $otp;
                $otpSession->mobile_email = $user->mobile_no;
                $otpSession->expire_at = now()->addMinutes(10);
                $otpSession->save();

                if ($otpSession) {
                    return view("auth.mobile-verify", ['data' => $user->mobile_no]);
                }
            } else {
                return redirect()->route('register')->with(['error' => ' Already Registered']);
            }
        }
        $data = new User;
        $data->name = $request->name;
        $data->mobile_no = $request->mobile;
        $data->email = $request->email;
        $data->password = Hash::make($request->password);
        $data->save();

        $selectedOption = $request->input('schoolName');
        $newData = $request->input('newSchool');

        if ($selectedOption === 'add-new' && $newData) {
            $roleSlug = Role::where('role_slug', 'school_student')->first();

            $request->validate([
                'newSchool' => 'required|string|unique:schools,name'
            ]);
            $school = new Schools();
            $school->name = $newData;
            $school->save();
            StudentDetails::create(['user_id' => $data->id, 'school_id' => $school->id]);
        } elseif ($selectedOption !== 'add-new') {
            StudentDetails::create(['user_id' => $data->id, 'school_id' => $selectedOption]);
        } elseif (!$selectedOption && !$newData) {
            $roleSlug = Role::where('role_slug', 'b2c_student')->first();
            StudentDetails::create(['user_id' => $data->id,]);
        }
        $userRole = new UserRole();
        $userRole->user_id = $data->id;
        $userRole->role_slug = $roleSlug->role_slug;
        $userRole->save();


        $otpSession = OtpSession::where('session_id', $data->id)->first();

        if (!$otpSession) {
            $otpSession = new OtpSession;
            $otpSession->session_id = $data->id;
        }

        $otp = rand(100000, 999999);
        session(['otp_value' => $otp, 'id' => $data->mobile_no]);
        $otpSession->otp = $otp;
        $otpSession->mobile_email = $data->mobile_no;
        $otpSession->expire_at = now()->addMinutes(10);
        $otpSession->save();

        if ($otpSession) {
            return view("auth.mobile-verify", ['data' => $data->mobile_no]);
        }
    }

    public function registerOtpCheck(Request $request)
    {
        $data = $request->id;
        $otpArray = $request->input('otp');
        $otp = implode('', $otpArray);

        $attempt = OtpSession::where('mobile_email', $data)
            ->where('otp_verified', 0)
            ->where('otp', $otp)
            ->where('expire_at', '>', now())
            ->orderBy('created_at', 'desc')
            ->first();

        if ($attempt == null) {
            $error = 'Please enter a valid OTP or your OTP has expired.';
            return view("auth.mobile-verify", ['data' => $data, 'error' => $error]);
        }
        $mobileVerification = User::where('mobile_no', $data)
            ->where('is_mobile_verified', 0)
            ->update(['is_mobile_verified' => 1]);

        return redirect()->route('login')->with('success', 'Registered Successfully');
    }
}
