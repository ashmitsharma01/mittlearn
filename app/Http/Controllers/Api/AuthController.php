<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Models\OtpSession;
use App\Models\User;
use App\Services\ApiResponseService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\PersonalAccessToken;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string',
                'email' => 'required|email',
                'mobile_no' => 'required|digits_between:10,11',
                'password' => 'required|min:8|confirmed',
                'terms_accepted' => 'required|accepted',
            ]);

            $existingUser = User::where('mobile_no', $request->mobile_no)->where('status',1)->first();

            if ($existingUser) {
                return $this->handleExistingUser($existingUser);
            }

            $user = $this->createUser($request);

            if ($user->save()) {
                $this->sendOtpMobile($user->mobile_no);
                return ApiResponseService::success(config('constants.API_MSG.MOBILE_NO_VERIFY'), [
                    'user' => $user,
                    'otp_message' => config('constants.API_MSG.OTP_SENT_SUCCESS'),
                ]);
            }

            return ApiResponseService::error(config('constants.API_STATUS_CODE.ERROR'), config('constants.API_MSG.REGISTRAION_ERROR'));
        }catch (ValidationException $e) {
            return $this->sendError(config('constants.API_MSG.VALIDATION_ERROR'), $e->errors(), 422);
        }  catch (\Exception $e) {
            return ApiResponseService::error(500, config('constants.API_MSG.REGISTRAION_ERROR') . $e->getMessage());
        }
    }

    public function login(LoginRequest $request)
    {
        try {
            $credentials = $this->formatCredentials($request->only('username', 'password'));

            if (Auth::attempt($credentials)) {
                $user = Auth::user();

                if (isset($credentials['email']) && !$user->is_email_verified) {
                    $this->sendOtpEmail($user->email);
                    return ApiResponseService::error(config('constants.API_STATUS_CODE.ERROR'), config('constants.API_MSG.EMAIL_ADDRESS_EXIST'), [
                        'otp_message' => config('constants.API_MSG.OTP_SENT_SUCCESS'),
                    ]);
                }

                $token = $user->createToken($user->name . 'AuthToken')->plainTextToken;
                return ApiResponseService::success(config('constants.API_MSG.ACCOUNT_LOGGIN_SUCCESS'), array_merge($user->toArray(), ['auth_token' => $token]));
            }

            return ApiResponseService::error(config('constants.API_STATUS_CODE.ERROR'), config('constants.API_MSG.INVALID_CREDENTIAL'));
        } catch (\Exception $e) {
            return ApiResponseService::error(500, message: config('constants.API_MSG.ACCOUNT_LOGGIN_FAILED') . $e->getMessage());
        }
    }

    public function loginOtp(Request $request)
    {
        try {
            $request->validate(['username' => 'required|string']);

            $username = $request->username;

            $user = $this->findUser($username);
            if (!$user) {
                return ApiResponseService::error(config('constants.API_STATUS_CODE.ERROR'), config('constants.API_MSG.NOT_FOUND_USER'));
            }

            if (filter_var($username, FILTER_VALIDATE_EMAIL)) {
                $otp = $this->sendOtpEmail($username);
            } else {
                $otp = $this->sendOtpMobile($username);
            }

            return ApiResponseService::success(config('constants.API_MSG.OTP_SENT_SUCCESS'), [
                'username' => $username,
                'otp' => $otp,
            ]);
        }catch (ValidationException $e) {
            return $this->sendError(config('constants.API_MSG.VALIDATION_ERROR'), $e->errors(), 422);
        }  catch (\Exception $e) {
            return ApiResponseService::error(500, config('constants.API_MSG.OTP_SENT_FAILED') . $e->getMessage());
        }
    }

    public function verifyOtp(Request $request)
    {
        try {
            $request->validate(['username' => 'required|string', 'otp' => 'required|digits:6']);

            $username = $request->username;
            $user = $this->findUser($username);
            if (!$user) {
                return ApiResponseService::error(config('constants.API_STATUS_CODE.ERROR'), config('constants.API_MSG.NOT_FOUND_USER'));
            }

            $otpSession = OtpSession::where('mobile_email', $username)
                ->where('otp_verified', 0)
                ->where('expire_at', '>', now())
                ->orderBy('created_at', 'desc')
                ->first();

            if (!$otpSession) {
                return ApiResponseService::error(config('constants.API_STATUS_CODE.ERROR'), config('constants.API_MSG.OTP_INVALID_EXPIRED'));
            }

            if ($otpSession->otp === $request->otp) {
                $otpSession->otp_verified = 1;
                $otpSession->save();
                Auth::login($user);
                $token = $user->createToken($user->name . 'AuthToken')->plainTextToken;

                return ApiResponseService::success(config('constants.API_MSG.ACCOUNT_LOGGIN_SUCCESS'), [
                    'user' => $user,
                    'auth_token' => $token,
                ]);
            }

            return ApiResponseService::error(config('constants.API_STATUS_CODE.ERROR'), config('constants.API_MSG.OTP_INVALID_EXPIRED'));
        }catch (ValidationException $e) {
            return $this->sendError(config('constants.API_MSG.VALIDATION_ERROR'), $e->errors(), 422);
        }  catch (\Exception $e) {
            return ApiResponseService::error(500, config('constants.API_MSG.OTP_INVALID_EXPIRED') . $e->getMessage());
        }
    }

    public function forgotPassword(Request $request)
    {
        try {
            $request->validate(['username' => 'required|string']);

            $username = $request->username;
            $user = $this->findUser($username);
            if (!$user) {
                return ApiResponseService::error(config('constants.API_STATUS_CODE.ERROR'), config('constants.API_MSG.NOT_FOUND_USER'));
            }

            if (filter_var($username, FILTER_VALIDATE_EMAIL)) {
                $otp = $this->sendOtpEmail($username);
            } else {
                $otp = $this->sendOtpMobile($username);
            }

            return ApiResponseService::success(config('constants.API_MSG.OTP_SENT_SUCCESS'), [
                'otp' => $otp,
            ]);
        }catch (ValidationException $e) {
            return $this->sendError(config('constants.API_MSG.VALIDATION_ERROR'), $e->errors(), 422);
        }  catch (\Exception $e) {
            return ApiResponseService::error(500, config('constants.API_MSG.CALL_FAILED'). $e->getMessage());
        }
    }

    public function resetPassword(Request $request)
    {
        try {
            $request->validate([
                'username' => 'required|string',
                'otp' => 'required|digits:6',
                'new_password' => 'nullable|string|min:8|confirmed',
            ]);

            $username = $request->username;
            $user = $this->findUser($username);
            if (!$user) {
                return ApiResponseService::error(config('constants.API_STATUS_CODE.ERROR'), config('constants.API_MSG.NOT_FOUND_USER'));
            }

            $otpSession = OtpSession::where('mobile_email', $username)
                ->where('otp_verified', 0)
                ->where('expire_at', '>', now())
                ->orderBy('created_at', 'desc')
                ->first();

            if ($otpSession && $otpSession->otp === $request->otp) {
                $otpSession->otp_verified = 1;
                $otpSession->save();

                if ($request->filled('new_password')) {
                    $user->password = Hash::make($request->new_password);
                    $user->save();
                    return ApiResponseService::success(config('constants.API_MSG.PASSWORD_RESET_SUCCESS'));
                }

                return ApiResponseService::success(config('constants.API_MSG.OTP_VERIFIED_SUCCESS'), [
                    'username' => $username,
                ]);
            }

            return ApiResponseService::error(config('constants.API_STATUS_CODE.ERROR'), config('constants.API_MSG.OTP_INVALID_EXPIRED'));
        }catch (ValidationException $e) {
            return $this->sendError(config('constants.API_MSG.VALIDATION_ERROR'), $e->errors(), 422);
        }  catch (\Exception $e) {
            return ApiResponseService::error(500, config('constants.API_MSG.CALL_FAILED') . $e->getMessage());
        }
    }

    public function logout(Request $request)
    {
        try {
            $request->user()->currentAccessToken()->delete();
            return ApiResponseService::success(config('constants.API_MSG.ACCOUNT_LOGGIN_SUCCESS'));
        } catch (\Exception $e) {
            return ApiResponseService::error(500, config('constants.API_MSG.CALL_FAILED') . $e->getMessage());
        }
    }

    public function changePassword(Request $request)
    {
        try {
            $request->validate([
                'password' => 'required|string|min:8', // Current password
                'newpassword' => 'required|string|min:8|confirmed', // New password with confirmation
            ]);

            // Get the bearer token from the request
            $token = $request->bearerToken();
            if (!PersonalAccessToken::findToken($token)) {
                return ApiResponseService::error(config('constants.API_STATUS_CODE.CALL_FAILED'), config('constants.API_MSG.INVALLID_TOKEN'));
            }

            $user = Auth::user();

            if (!Hash::check($request->password, $user->password)) {
                return ApiResponseService::error(config('constants.API_STATUS_CODE.CALL_FAILED'), config('constants.API_MSG.INVALLID_TOKEN'));
            }

            $user->update(['password' => Hash::make($request->newpassword)]);
            return ApiResponseService::success(config('constants.API_MSG.PASSWORD_RESET_SUCCESS'), $user);
        }catch (ValidationException $e) {
            return $this->sendError(config('constants.API_MSG.VALIDATION_ERROR'), $e->errors(), 422);
        }  catch (\Exception $e) {
            return ApiResponseService::error(500, config('constants.API_MSG.CALL_FAILED') . $e->getMessage());
        }
    }
    public function verifyEmailMobile(Request $request)
    {
        try {
            $request->validate([
                'username' => 'required|string',
            ]);

            $token = $request->bearerToken();
            if (!PersonalAccessToken::findToken($token)) {
                return ApiResponseService::error(config('constants.API_STATUS_CODE.CALL_FAILED'), config('constants.API_MSG.INVALLID_TOKEN'));
            }

            $user = Auth::user();
            $username = $request->username;

            if (filter_var($username, FILTER_VALIDATE_EMAIL)) {
                // Verify Email
                if (!$user->is_email_verified) {
                    $otp = $this->sendOtpEmail($username);
                    return ApiResponseService::success(config('constants.API_MSG.OTP_SENT_SUCCESS'), [
                        'otp_message' => config('constants.API_MSG.OTP_SENT_SUCCESS'),
                        'otp' => $otp,
                    ]);
                }
                return ApiResponseService::error(config('constants.API_STATUS_CODE.CALL_FAILED'), 'Email is already verified.');
            } else {
                // Verify Mobile
                if (!$user->is_mobile_verified) {
                    $otp = $this->sendOtpMobile($username);
                    return ApiResponseService::success(config('constants.API_MSG.OTP_SENT_SUCCESS'), [
                        'otp_message' => config('constants.API_MSG.OTP_SENT_SUCCESS'),
                        'otp' => $otp,
                    ]);
                }
                return ApiResponseService::error(config('constants.API_STATUS_CODE.CALL_FAILED'), 'Mobile number is already verified.');
            }
        }catch (ValidationException $e) {
            return $this->sendError(config('constants.API_MSG.VALIDATION_ERROR'), $e->errors(), 422);
        }  catch (\Exception $e) {
            return ApiResponseService::error(500, config('constants.API_STATUS_CODE.CALL_FAILED') . $e->getMessage());
        }
    }

    public function verifyEmailMobileOtp(Request $request)
    {
        try {
            $request->validate([
                'username' => 'required|string',
                'otp' => 'required|digits:6',
            ]);

            $token = $request->bearerToken();
            if (!PersonalAccessToken::findToken($token)) {
                return ApiResponseService::error(config('constants.API_STATUS_CODE.CALL_FAILED'), config('constants.API_MSG.INVALLID_TOKEN'));
            }

            $user = Auth::user();
            $username = $request->username;

            $otpSession = OtpSession::where('mobile_email', $username)
                ->where('otp_verified', 0)
                ->where('expire_at', '>', now())
                ->orderBy('created_at', 'desc')
                ->first();

            if (!$otpSession) {
                return ApiResponseService::error(config('constants.API_STATUS_CODE.CALL_FAILED'), config('constants.API_MSG.OTP_INVALID_EXPIRED'));
            }

            // Verify OTP
            if ($otpSession->otp === $request->otp) {
                $otpSession->otp_verified = 1;
                $otpSession->save();

                // Update the user's verification status based on the username type (email or mobile)
                if (filter_var($username, FILTER_VALIDATE_EMAIL)) {
                    $user->is_email_verified = 1; // Mark email as verified
                } else {
                    $user->is_mobile_verified = 1; // Mark mobile as verified
                }

                $user->save();
                return ApiResponseService::success(config('constants.API_MSG.OTP_VERIFIED_SUCCESS') .'and ' . (filter_var($username, FILTER_VALIDATE_EMAIL) ? 'email' : 'mobile number') . ' verified.', $user);
            }

            return ApiResponseService::error(config('constants.API_STATUS_CODE.CALL_FAILED'), config('constants.API_MSG.OTP_INVALID_EXPIRED'));
        }catch (ValidationException $e) {
            return $this->sendError(config('constants.API_MSG.VALIDATION_ERROR'), $e->errors(), 422);
        }  catch (\Exception $e) {
            return ApiResponseService::error(500, config('constants.API_STATUS_CODE.CALL_FAILED') . $e->getMessage());
        }
    }

    // Helper methods
    private function sendOtpEmail($email)
    {
        try {
            return $this->sendOtp($email, 'email');
        } catch (\Exception $e) {
            return ApiResponseService::error(500, config('constants.API_MSG.OTP_SENT_FAILED')  . $e->getMessage());
        }
    }

    private function sendOtpMobile($mobileNo)
    {
        try {
            return $this->sendOtp($mobileNo, 'mobile');
        } catch (\Exception $e) {
            return ApiResponseService::error(500, config('constants.API_MSG.OTP_SENT_FAILED')  . $e->getMessage());
        }
    }

    private function sendOtp($recipient, $type)
    {
        try {
            $otp = rand(100000, 999999);
            OtpSession::create([
                'session_id' => session()->getId(),
                'otp' => $otp,
                'mobile_email' => $recipient,
                'otp_verified' => 0,
                'expire_at' => now()->addMinutes(5),
            ]);
            return $otp;
        } catch (\Exception $e) {
            throw new \Exception(config('constants.API_MSG.OTP_SENT_FAILED') . $e->getMessage());
        }
    }

    private function findUser($username)
    {
        if (filter_var($username, FILTER_VALIDATE_EMAIL)) {
            return User::where('email', $username)->first();
        } else {
            return User::where('mobile_no', $username)->first();
        }
    }

    private function handleExistingUser($user)
    {
        if ($user->is_mobile_verified == 1) {
            return ApiResponseService::error(config('constants.API_STATUS_CODE.CALL_FAILED'), config('constants.API_MSG.MOBILE_NO_EXIST'));
        } else {
            $this->sendOtpMobile($user->mobile_no);
            return ApiResponseService::error(config('constants.API_STATUS_CODE.CALL_FAILED'), config('constants.API_MSG.MOBILE_NO_VERIFY'), [
                'otp_message' => config('constants.API_MSG.OTP_SENT_SUCCESS'),
            ]);
        }
    }

    private function createUser($request)
    {
        return new User([
            'name' => $request->name,
            'email' => $request->email,
            'mobile_no' => $request->mobile_no,
            'password' => Hash::make($request->password),
        ]);
    }

    private function formatCredentials($credentials)
    {
        if (filter_var($credentials['username'], FILTER_VALIDATE_EMAIL)) {
            return ['email' => $credentials['username'], 'password' => $credentials['password']];
        } else {
            return ['mobile_no' => $credentials['username'], 'password' => $credentials['password']];
        }
    }
}
