<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Board;
use App\Models\City;
use App\Models\Medium;
use App\Models\Role;
use App\Models\SchoolAssignedClass;
use App\Models\SchoolClass;
use App\Models\Schools;
use App\Models\State;
use App\Models\StudentDetails;
use App\Models\User;
use App\Models\UserAdditionalDetail;
use App\Models\UserLog;
use App\Models\UserRole;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public $data = [];
    public function userCreate()
    {
        $this->data['roles'] = Role::pluck('role_name', 'role_slug');
        $this->data['users'] = User::pluck('name');
        $this->data['boards'] = Board::pluck('name');
        $this->data['mediums'] = Medium::pluck('name');
        $this->data['classes'] = SchoolClass::pluck('name', 'id');
        $this->data['cities'] = City::pluck('city', 'id');
        $this->data['states'] = State::pluck('name', 'id');
        return view('admin.user.add', $this->data);
    }

    public function userSave(Request $request)
    {
        // dd($request->all());
        if ($request->id > 0) {
            $success = config('constants.FLASH_REC_UPDATE_1');
            $error = config('constants.FLASH_REC_UPDATE_0');
        } else {
            $success = config('constants.FLASH_REC_ADD_1');
            $error = config('constants.FLASH_REC_ADD_0');
        }

        $role = $request->input('role');
        $role_selected = $role ?? $request->selectedRole;
        switch ($role_selected) {
            case 'super_admin':
                $request->validate([]);
            case 'admin':
                $request->validate([]);
            case 'school_admin':
                $request->validate([
                    'assign_to' => 'required',
                    'name' => 'required',
                    'school_board' => 'required',
                    'school_medium' => 'required',
                    'grade' => 'required',
                    'school_affiliation' => 'required|numeric',
                    'school_registration_no' => 'required|numeric',
                    'assign_distributor' => 'required',
                    'onboardERP' => 'required|nullable|boolean',
                    'pincode' => 'required|numeric',
                    'state' => 'required',
                    'district' => 'required',
                    'address_1' => 'required',
                    'address_2' => 'required',
                    'landmark' => 'required',
                    'bank_name' => 'required',
                    'acc_holder_name' => 'required',
                    'branch_name' => 'required',
                    'acc_no' => 'required|numeric',
                    'ifsc_code' => 'required',
                ]);

                $user = User::updateOrCreate(
                    [
                        'id' => $request->id,
                    ],
                    [
                        'name' => $request->name,
                        'email' => $request->email,
                        'created_by' => Auth::id(),
                        'password' => Hash::make('Mitt@123'),
                        'is_email_verified' => 1,
                        'is_mobile_verified' => 1,
                    ]
                );
                if (!$user) {
                    return redirect()->back()->with(['error' => config('constants.API_MSG.REC_ADD_FAILED')]);
                }
                $userrole = UserRole::updateOrCreate(
                    ['user_id' => $user->id],
                    ['role_slug' => $role_selected]
                );
                if (!$userrole) {
                    return redirect()->back()->with(['error' => config('constants.API_MSG.REC_ADD_FAILED')]);
                }

                $school = Schools::updateOrCreate(
                    [
                        'user_id' => $request->id,
                    ],
                    [
                        'user_id' => $user->id,
                        'is_verified_by_admin' => 1,
                        'is_varified_by' => Auth::id(),
                        'name' => $request->name,
                        'address' => $request->address_1,
                        'city' => $request->district,
                        'state' => $request->state,
                        'postal_code' => $request->pincode,
                    ]
                );

                if (!$school) {
                    return redirect()->back()->with(['error' => config('constants.API_MSG.REC_ADD_FAILED')]);
                }

                foreach ($request->class as $value) {
                    $school_assigned_class = SchoolAssignedClass::updateOrCreate(
                        ['school_id' => $school->id, 'class_id' => $value],
                        [
                            'school_id' => $school->id,
                            'class_id' => $value,
                        ]
                    );
                }

                if (!$school_assigned_class) {
                    return redirect()->back()->with(['error' => config('constants.API_MSG.REC_ADD_FAILED')]);
                }

                // dd($request->all());
                $user_addtional_detail = UserAdditionalDetail::updateOrCreate(
                    [
                        'user_id' => $request->id,
                    ],
                    [
                        'role' => $role_selected,
                        'user_id' => $user->id,
                        'assign_to' => $request->assign_to,
                        'lead' => $request->lead,
                        'parent_school_name' => $request->parent_school_name,
                        'city' => $request->district,
                        'state' => $request->state,
                        'website' => $request->website,
                        'decision_maker' => $request->decision_maker,
                        'decision_maker_mobile_no' => $request->decision_maker_mobile_no,
                        'decision_maker_role' => $request->decision_maker_role,
                        'school_board' => $request->school_board,
                        'school_medium' => $request->school_medium,
                        'strength' => $request->strength,
                        'grade' => $request->grade,
                        'school_affiliation_no' => $request->school_affiliation,
                        'school_registration_no' => $request->school_registration_no,
                        'incorporation_date' => $request->incorporation_date,
                        'assign_distributor' => $request->assign_distributor,
                        'gst_no' => $request->gst_no,
                        'board_erp' => $request->onboardERP,
                        'address' => $request->address_2,
                        'landmark' => $request->landmark,
                        'bank_name' => $request->bank_name,
                        'acc_holder_name' => $request->acc_holder_name,
                        'branch_name' => $request->branch_name,
                        'acc_no' => $request->acc_no,
                        'ifsc_code' => $request->ifsc_code,
                    ]
                );

                if (!$user_addtional_detail) {
                    return redirect()->back()->with(['error' => config('constants.API_MSG.REC_ADD_FAILED')]);
                }

                return redirect()->back()->with(['success' => $success]);


            case 'school_student':
                $request->validate([
                    'name' => 'required',
                    'admission_no' => 'required',
                    'parent_mobile_no' => 'required|numeric',
                    'class' => 'required',
                    'section' => 'required',
                    'admission_date' => 'required|date',
                    'dob' => 'required|date',
                ]);
                $user = User::updateOrCreate(
                    [
                        'id' => $request->id,
                    ],
                    [
                        'name' => $request->name,
                        'mobile_no' => $request->parent_mobile_no,
                        'created_by' => Auth::id(),
                        'password' => Hash::make('Mitt@123'),
                        'is_email_verified' => 1,
                        'is_mobile_verified' => 1,
                    ]
                );

                if (!$user) {
                    return redirect()->back()->with(['error' => config('constants.API_MSG.REC_ADD_FAILED')]);
                }

                $userrole = UserRole::updateOrCreate(
                    ['user_id' => $user->id],
                    ['role_slug' => $role_selected]
                );

                if (!$userrole) {
                    return redirect()->back()->with(['error' => config('constants.API_MSG.REC_ADD_FAILED')]);
                }

                $admissionDate = Carbon::hasFormat($request->admission_date, 'm/d/Y') ? Carbon::createFromFormat('m/d/Y', $request->admission_date)->format('Y-m-d') : $request->admission_date;
                $dob = Carbon::hasFormat($request->dob, 'm/d/Y') ? Carbon::createFromFormat('m/d/Y', $request->dob)->format('Y-m-d') : $request->dob;

                $studentdetail = StudentDetails::updateOrCreate(
                    [
                        'user_id' => $request->id,
                    ],
                    [
                        'user_id' => $user->id,
                        'doj' => $admissionDate,
                        'dob' => $dob,
                        'class' => $request->class,
                        'section' => $request->section,
                    ]
                );

                if (!$studentdetail) {
                    return redirect()->back()->with(['error' => config('constants.API_MSG.REC_ADD_FAILED')]);
                }

                $user_addtional_detail = UserAdditionalDetail::updateOrCreate(
                    [
                        'user_id' => $request->id,
                    ],
                    [
                        'role' => $role_selected,
                        'user_id' => $user->id,
                        'admission_no' => $request->admission_no,
                    ]
                );

                if (!$user_addtional_detail) {
                    return redirect()->back()->with(['error' => config('constants.API_MSG.REC_ADD_FAILED')]);
                }

                return redirect()->back()->with(['success' => $success]);

            case 'parent':
                $request->validate([]);

            case 'school_teacher':
                $request->validate([
                    'name' => 'required',
                    'last_name' => 'required',

                    'gender' => 'required',
                    'mobile_no' => "required|numeric|unique:users,mobile_no,$request->id",
                    'email' => "required|email|unique:users,email,$request->id",
                    'address' => 'required',
                    'city' => 'required',
                    'state' => 'required',
                    'country' => 'required',
                    'qualification' => 'required',
                    'experience' => 'required',
                    'age' => 'required|numeric',
                ]);

                if ($request->subject || $request->class) {
                    $request->validate([
                        'subject' => 'required',
                        'class' => 'required',
                        'dob' => 'required|date',
                    ]);
                } else {
                    $request->validate([
                        'classes_assigned' => 'required|boolean',
                    ]);
                }

                $user = User::updateOrCreate(
                    [
                        'id' => $request->id,
                    ],
                    [
                        'name' => $request->name,
                        'mobile_no' => $request->mobile_no,
                        'email' => $request->email,
                        'created_by' => Auth::id(),
                        'password' => Hash::make('Mitt@123'),
                        'is_email_verified' => 1,
                        'is_mobile_verified' => 1,
                    ]
                );

                if (!$user) {
                    return redirect()->back()->with(['error' => config('constants.API_MSG.REC_ADD_FAILED')]);
                }

                $userrole = UserRole::updateOrCreate(
                    ['user_id' => $user->id],
                    ['role_slug' => $role_selected]
                );

                if (!$userrole) {
                    return redirect()->back()->with(['error' => config('constants.API_MSG.REC_ADD_FAILED')]);
                }

                if ($request->dob) {
                    $dob = Carbon::createFromFormat('m/d/Y', $request->dob)->format('Y-m-d');
                }

                $user_addtional_detail = UserAdditionalDetail::updateOrCreate(
                    [
                        'user_id' => $request->id,
                    ],
                    [
                        'role' => $role_selected,
                        'user_id' => $user->id,
                        'last_name' => $request->last_name,
                        'gender' => $request->gender,
                        'age' => $request->age,
                        'address' => $request->address,
                        'city' => $request->city,
                        'state' => $request->state,
                        'country' => $request->country,
                        'qualification' => $request->qualification,
                        'class_assigned' => $request->classes_assigned,
                        'experience' => $request->experience,
                        'dob' => $dob ?? null,
                        'assigned_classes' => $request->class ? implode(',', $request->class) : 'null',
                        'assigned_subjects' => $request->subject ? implode(',', $request->subject) : 'null',
                    ]
                );

                if (!$user_addtional_detail) {
                    return redirect()->back()->with(['error' => config('constants.API_MSG.REC_ADD_FAILED')]);
                }
                return redirect()->back()->with(['success' => $success]);

            case 'instructor':
                // dd($request->all());
                $request->validate([
                    'name' => 'required',
                    'last_name' => 'required',
                    'image' => 'nullable |mimes:jpeg,jpg,png,gif|max:2048',

                    'gender' => 'required',
                    'mobile_no' => "required|numeric|unique:users,mobile_no,$request->id",
                    'email' => "required|email|unique:users,email,$request->id",
                    'address' => 'required',
                    'city' => 'required',
                    'state' => 'required',
                    'country' => 'required',
                    'qualification' => 'required',
                    'experience' => 'required',
                    'age' => 'required|numeric',
                    'designation' => 'required',
                    'about' => 'required',
                ]);
                if ($request->hasFile('image')) {
                    $existingImage = User::where('id', $request->id)->first();
                    if ($existingImage && Storage::disk('public')->exists('uploads/user/profile_image/' . $existingImage->image)) {
                        Storage::disk('public')->delete('uploads/user/profile_image/' . $existingImage->image);
                    }
                    $profileImage = $request->file('image');
                    $extension = $profileImage->getClientOriginalExtension();
                    $fileName = time() . '.' . $extension;
                    Storage::disk('public')->put('uploads/user/profile_image/' . $fileName, file_get_contents($profileImage));
                }
                $additionalImage = User::where('id', $request->id)->first();
                $user = User::updateOrCreate(
                    [
                        'id' => $request->id,
                    ],
                    [
                        'name' => $request->name,
                        'mobile_no' => $request->mobile_no,
                        'email' => $request->email,
                        'created_by' => Auth::id(),
                        'image' => $fileName ?? $additionalImage->image,
                        'password' => Hash::make('Mitt@123'),
                        'is_email_verified' => 1,
                        'is_mobile_verified' => 1,

                    ]
                );

                if (!$user) {
                    return redirect()->back()->with(['error' => config('constants.API_MSG.REC_ADD_FAILED')]);
                }

                $userrole = UserRole::updateOrCreate(
                    ['user_id' => $user->id],
                    ['role_slug' => $role_selected]
                );

                if (!$userrole) {
                    return redirect()->back()->with(['error' => config('constants.API_MSG.REC_ADD_FAILED')]);
                }

                if ($request->dob) {
                    $dob = Carbon::createFromFormat('m/d/Y', $request->dob)->format('Y-m-d');
                }
                $user_addtional_detail = UserAdditionalDetail::updateOrCreate(
                    [
                        'user_id' => $request->id,
                    ],
                    [
                        'role' => $role_selected,
                        'user_id' => $user->id,
                        'last_name' => $request->last_name,
                        'gender' => $request->gender,
                        'age' => $request->age,
                        'address' => $request->address,
                        'city' => $request->city,
                        'state' => $request->state,
                        'country' => $request->country,
                        'qualification' => $request->qualification,
                        'experience' => $request->experience,
                        'designation' => $request->designation,
                        'about' => $request->about,
                        'facebook' => $request->facebook,
                        'instagram' => $request->instagram,
                        'linkedin' => $request->linkedin,
                        'twitter' => $request->twitter,
                    ]
                );

                if (!$user_addtional_detail) {
                    return redirect()->back()->with(['error' => config('constants.API_MSG.REC_ADD_FAILED')]);
                }
                return redirect()->back()->with(['success' => $success]);

            case 'leaders':
                $request->validate([
                    'name' => 'required',
                    'last_name' => 'required',
                    'designation' => 'required',
                    'about' => 'required',
                    'image' => 'nullable |mimes:jpeg,jpg,png,gif|max:2048',
                ]);
                if ($request->hasFile('image')) {
                    $existingImage = User::where('id', $request->id)->first();
                    if ($existingImage && Storage::disk('public')->exists('uploads/user/profile_image/' . $existingImage->image)) {
                        Storage::disk('public')->delete('uploads/user/profile_image/' . $existingImage->image);
                    }
                    $profileImage = $request->file('image');
                    $extension = $profileImage->getClientOriginalExtension();
                    $fileName = time() . '.' . $extension;
                    Storage::disk('public')->put('uploads/user/profile_image/' . $fileName, file_get_contents($profileImage));
                }
                $additionalImage = User::where('id', $request->id)->first();
                $user = User::updateOrCreate(
                    [
                        'id' => $request->id,
                    ],
                    [
                        'name' => $request->name,
                        'mobile_no' => $request->mobile_no,
                        'email' => $request->email,
                        'created_by' => Auth::id(),
                        'image' => $fileName ?? $additionalImage->image,
                        'password' => Hash::make('Mitt@123'),
                        'is_email_verified' => 1,
                        'is_mobile_verified' => 1,

                    ]
                );
                if (!$user) {
                    return redirect()->back()->with(['error' => config('constants.API_MSG.REC_ADD_FAILED')]);
                }

                $userrole = UserRole::updateOrCreate(
                    ['user_id' => $user->id],
                    ['role_slug' => $role_selected]
                );

                if (!$userrole) {
                    return redirect()->back()->with(['error' => config('constants.API_MSG.REC_ADD_FAILED')]);
                }
                $user_addtional_detail = UserAdditionalDetail::updateOrCreate(
                    [
                        'user_id' => $request->id,
                    ],
                    [
                        'role' => $role_selected,
                        'user_id' => $user->id,
                        'last_name' => $request->last_name,
                        'gender' => $request->gender,
                        'age' => $request->age,
                        'designation' => $request->designation,
                        'about' => $request->about,
                        'facebook' => $request->facebook,
                        'instagram' => $request->instagram,
                        'linkedin' => $request->linkedin,
                        'twitter' => $request->twitter,
                    ]
                );

                if (!$user_addtional_detail) {
                    return redirect()->back()->with(['error' => config('constants.API_MSG.REC_ADD_FAILED')]);
                }
                return redirect()->back()->with(['success' => $success]);

            case 'b2c_student':
                $request->validate([
                    'name' => 'required|max:255',
                ]);

                $user = User::updateOrCreate(
                    [
                        'id' => $request->id,
                    ],
                    [
                        'name' => $request->name,
                        'mobile_no' => $request->mobile_no,
                        'email' => $request->email,
                        'password' => Hash::make($request->password),
                        'created_by' => Auth::id(),
                        'is_email_verified' => 1,
                        'is_mobile_verified' => 1,

                    ]
                );

                if (!$user) {
                    return redirect()->back()->with(['error' => config('constants.API_MSG.REC_ADD_FAILED')]);
                }
                // Add role to user_role table
                $userrole = UserRole::updateOrCreate(
                    ['user_id' => $user->id],
                    ['role_slug' => $role_selected]
                );

                if (!$userrole) {
                    return redirect()->back()->with(['error' => config('constants.API_MSG.REC_ADD_FAILED')]);
                }

                $studentdetail = StudentDetails::updateOrCreate(
                    [
                        'user_id' => $request->id,
                    ],
                    [
                        'user_id' => $user->id,
                    ]
                );
                if (!$studentdetail) {
                    return redirect()->back()->with(['error' => config('constants.API_MSG.REC_ADD_FAILED')]);
                }

                $user_addtional_detail = UserAdditionalDetail::updateOrCreate(['user_id' => $request->id], ['role' => $role_selected, 'user_id' => $user->id]);

                if (!$user_addtional_detail) {
                    return redirect()->back()->with(['error' => config('constants.API_MSG.REC_ADD_FAILED')]);
                }
                return redirect()->back()->with(['success' => $success]);

            default:
                return redirect()->back()->with(['error' => $error]);
        }
        // return redirect()->back()->with(['error' => $error]);

    }

    public function userShow(Request $request)
    {
        $query = UserRole::with('role')
            ->join('users', 'user_roles.user_id', '=', 'users.id')
            ->select('users.*', 'user_roles.role_slug as role_slug');

        // Apply search filters
        if ($request->filled('name')) {
            $query->where('users.name', 'like', '%' . $request->input('name') . '%');
        }

        if ($request->filled('mobile_no')) {
            $query->where('users.mobile_no', 'like', '%' . $request->input('mobile_no') . '%');
        }

        if ($request->filled('email')) {
            $query->where('users.email', 'like', '%' . $request->input('email') . '%');
        }

        // Optional: filter by role
        if ($request->filled('role')) {
            $query->where('user_roles.role_slug', $request->input('role'));
        }

        // Order and paginate
        $this->data['datas'] = $query->orderBy('users.created_at', 'DESC')->paginate(config('constants.PAGINATION.default'));
        // Pass role for optional filters
        $this->data['role'] = $request->input('role');

        return view('admin.user.index', $this->data);
    }


    public function viewUser($id)
    {
        $school_id = Schools::where('user_id', $id)->pluck('id');
        $this->data['roles'] = Role::pluck('role_name', 'role_slug');
        $this->data['users'] = User::pluck('name');
        $this->data['boards'] = Board::pluck('name');
        $this->data['mediums'] = Medium::pluck('name');
        $this->data['school_assigned_class'] = SchoolAssignedClass::where('school_id', $school_id[0] ?? null)->pluck('class_id')->toArray();
        $this->data['cities'] = City::all();
        $this->data['states'] = State::pluck('name', 'id');
        $this->data['classes'] = SchoolClass::pluck('name', 'id');
        $this->data['data'] = User::where('id', $id)->with(['userRole.role', 'userAdditionalDetail', 'studentDetails'])->first();
        // return  $this->data['data'];
        return view('admin.user.user-profile', $this->data)->with('viewOnly', true);
    }

    public function editUser($id)
    {
        $school_id = Schools::where('user_id', $id)->pluck('id');
        $this->data['roles'] = Role::pluck('role_name', 'role_slug');
        $this->data['users'] = User::pluck('name');
        $this->data['boards'] = Board::pluck('name');
        $this->data['mediums'] = Medium::pluck('name');
        $this->data['school_assigned_class'] = SchoolAssignedClass::where('school_id', $school_id[0] ?? null)->pluck('class_id')->toArray();
        $this->data['cities'] = City::all();
        $this->data['states'] = State::pluck('name', 'id');
        $this->data['classes'] = SchoolClass::pluck('name', 'id');
        $this->data['data'] = User::where('id', $id)->with(['userRole', 'userAdditionalDetail', 'studentDetails'])->first();
        return view('admin.user.add', $this->data);
    }

    public function userDelete($id)
    {
        $data = User::where('id', $id)->first();
        // dd($data);
        $data->delete();
        return redirect()->back()->with(['success' => config('constants.FLASH_REC_DELETE_1')]);
    }

    public function userActiveInactive($id, Request $request)
    {
        $user = User::where('id', $id)->first();
        if ($user) {
            $userJson = $user->toJson();
            $userlog = UserLog::create([
                'user_id' => $user->id,
                'updated_by' => Auth::id(),
                'title' => 'User Updated',
                'uri' => $request->getBaseUrl(),
                'action_as' => ($user->status == 1) ? 'user_inactive' : 'user_active',
                'json_data' => $userJson,
                'log_type' => 'user_update',
                'log_date' => now(),
            ]);
            $user->status = ($user->status == 1) ? 0 : 1;
            $user->save(['status']);
            if ($userlog) {
                return redirect()->back()->with(['success' => config('constants.FLASH_STATUS')]);
            }
            return redirect()->back()->with(['success' => config('constants.FLASH_TRY_CATCH')]);
        }
    }

    public function downloadSampleFile($roleKey)
    {
        $filePath = public_path("admin/sample-files/{$roleKey}-sample-file.xlsx");

        if (!file_exists($filePath)) {
            return response()->json(['error' => 'File not found'], 404);
        }

        return response()->download($filePath, "{$roleKey}-sample-file.xlsx");
    }
}
