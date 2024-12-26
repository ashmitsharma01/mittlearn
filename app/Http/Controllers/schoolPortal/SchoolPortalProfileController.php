<?php

namespace App\Http\Controllers\schoolPortal;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\SchoolClass;
use App\Models\Schools;
use App\Models\State;
use App\Models\Subject;
use App\Models\User;
use App\Models\UserAdditionalDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class SchoolPortalProfileController extends Controller
{
    public $data = [];
    public function uploadProfileImage(Request $request)
    {
        $request->validate([
            'profile_image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user = auth()->user(); // Get the authenticated user

        // Delete the old profile image if it exists
        if ($user && $user->image && Storage::disk('public')->exists('uploads/user/profile_image/' . $user->image)) {
            Storage::disk('public')->delete('uploads/user/profile_image/' . $user->image);
        }

        // Upload the new profile image
        $profileImage = $request->file('profile_image');
        $extension = $profileImage->getClientOriginalExtension();
        $fileName = time() . '.' . $extension;
        $filePath = 'uploads/user/profile_image/' . $fileName;

        Storage::disk('public')->put($filePath, file_get_contents($profileImage));

        // Update the user's profile image path
        $user->image = $fileName;
        $user->save();

        // Return the full URL for the uploaded file
        return response()->json([
            'success' => true,
            'filePath' => asset('storage/' . $filePath),
        ]);
    }

    public function changePassword(Request $request)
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
        return back()->with('success', 'Password successfully changed!');
    }

    public function updateProfileDetails(Request $request)
    {
        try {
            $request->validate([
                // 'website' => 'nullable|url',
                'decision_maker' => 'required|string|max:255',
                'decision_maker_mobile_no' => 'required|numeric|digits:10',
                // 'school_board' => 'required|integer|exists:school_boards,id',
                // 'school_medium' => 'required|array',
                // 'school_medium.*' => 'integer|exists:school_mediums,id',

            ]);
            $userId = $request->input('id');
            $schoolDetails = UserAdditionalDetail::where('user_id', $userId)->first();
            if (!$schoolDetails) {
                return redirect()->route('sp.dashboard')->with('error', 'No details found for the selected school.');
            }
            if ($schoolDetails) {
                $schoolDetails->website = $request->website;
                $schoolDetails->decision_maker = $request->decision_maker;
                $schoolDetails->decision_maker_mobile_no = $request->decision_maker_mobile_no;
                $schoolDetails->school_medium = implode(',', $request->school_medium); // Convert array to comma-separated string
                $schoolDetails->save();
            }
            return redirect()->route('sp.dashboard')->with('success', 'Your Data updated successfully');
        } catch (\TypeError $e) {
            return redirect()->route('sp.dashboard')->with('error', 'A type error occurred while updating your data. Please try again.');
        } catch (\Exception $e) {
            return redirect()->route('sp.dashboard')->with('error', 'An error occurred while updating your data. Please try again.');
        }
    }
    public function updateProfileAddress(Request $request)
    {
        try {
            $request->validate([
                // 'website' => 'nullable|url',
                'postal_code' => 'required|string|max:20',
                'state' => 'required|string|max:255',
                'city' => 'required|string|max:255',
                'address' => 'required|string|max:255',
            ]);
            $userId = $request->input('id');
            $schoolDetails = Schools::where('user_id', $userId)->first();
            if (!$schoolDetails) {
                return redirect()->route('sp.dashboard')->with('error', 'No details found for the selected school.');
            }

            if ($schoolDetails) {
                $schoolDetails->postal_code = $request->postal_code;
                $schoolDetails->state = $request->state;
                $schoolDetails->city = $request->city;
                $schoolDetails->address = $request->address; // Convert array to comma-separated string
                $schoolDetails->save();
            }
            return redirect()->route('sp.dashboard')->with('success', 'Your Data updated successfully');
        } catch (\TypeError $e) {
            return redirect()->route('sp.dashboard')->with('error', 'A type error occurred while updating your data. Please try again.');
        } catch (\Exception $e) {
            return redirect()->route('sp.dashboard')->with('error', 'An error occurred while updating your data. Please try again.');
        }
    }


}
