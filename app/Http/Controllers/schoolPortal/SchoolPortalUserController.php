<?php

namespace App\Http\Controllers\schoolPortal;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\Role;
use App\Models\SchoolClass;
use App\Models\State;
use App\Models\StudentDetails;
use App\Models\Subject;
use App\Models\User;
use App\Models\UserAdditionalDetail;
use App\Models\UserRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class SchoolPortalUserController extends Controller
{
    public $data = [];
    public function studentManager()
    {
        $this->data['classes'] = SchoolClass::pluck('name', 'id');
        $this->data['students'] = User::where('created_by', Auth::id())->with(['userAdditionalDetail', 'studentDetails'])
            ->whereHas('userAdditionalDetail', function ($query) {
                $query->where('role', 'school_student');

            })->orderBy('created_at', 'DESC')->paginate(10);
        $this->data['roles'] = Role::get();
        return view('schoolPortal.student_manager', $this->data);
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
            case 'school_student':
                $request->validate([
                    'name' => 'required',
                    'admission_no' => 'required',
                    'parent_mobile_no' => ['required', 'regex:/^\d{10}$/'],
                    'class' => 'required',
                    'section' => 'required',
                    'admission_date' =>  ['required', 'date_format:m/d/Y'],
                    'dob' => ['required', 'date_format:m/d/Y'],
                ]);
                $user = User::updateOrCreate(
                    [
                        'id' => $request->id,
                    ],
                    [
                        'name' => $request->name,
                        'mobile_no' => $request->parent_mobile_no,
                        'created_by' => Auth::id(),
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

                // $admissionDate = Carbon::hasFormat($request->admission_date, 'm/d/Y') ? Carbon::createFromFormat('m/d/Y', $request->admission_date)->format('Y-m-d') : $request->admission_date;
                // $dob = Carbon::hasFormat($request->dob, 'm/d/Y') ? Carbon::createFromFormat('m/d/Y', $request->dob)->format('Y-m-d') : $request->dob;

                $admissionDate = Carbon::parse($request->admission_date)->format('Y-m-d');
                $dob = Carbon::parse($request->dob)->format('Y-m-d');

                $studentdetail = StudentDetails::updateOrCreate(
                    [
                        'user_id' => $user->id,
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
                        'user_id' => $user->id,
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



            case 'teacher':
                $request->validate([
                    'name' => 'required',
                    'last_name' => 'required',

                    'gender' => 'required',
                    'mobile_no' => [
                        'required',
                        'numeric',
                        'regex:/^\d{10}$/',
                        'unique:users,mobile_no,' . $request->id
                    ],
                    'email' => [
                        'required',
                        'email',
                        'unique:users,email,' . $request->id,
                        'regex:/^(.+)@(.+)\.(com|in|org|info)$/i'
                    ],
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
                    // $dob = Carbon::createFromFormat('m/d/Y', $request->dob)->format('Y-m-d');
                    $dob = Carbon::parse($request->dob)->format('Y-m-d');

                }

                $user_addtional_detail = UserAdditionalDetail::updateOrCreate(
                    [
                        'user_id' => $user->id,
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

            default:
                return redirect()->back()->with(['error' => $error]);
        }
        // return redirect()->back()->with(['error' => $error]);

    }
    public function teacherManager(Request $request)
    {
        $this->data['subjects'] = Subject::pluck('name', 'id');
        $this->data['classes'] = SchoolClass::pluck('name', 'id');
        $this->data['cities'] = City::all();
        $this->data['states'] = State::pluck('name', 'id');
        $this->data['teachers'] = User::where('created_by', Auth::id())->with('userAdditionalDetail')
            ->whereHas('userAdditionalDetail', function ($query) {
                $query->where('role', 'teacher');
            })->orderBy('created_at', 'DESC')->paginate(10);
            $this->data['roles'] = Role::get();

        // dd($this->data['teachers']);
        return view('schoolPortal.teacher_manager', $this->data);
    }

    public function getCities($state)
    {
        $cities = City::where('state_id', $state)->pluck('city', 'id');
        return response()->json($cities);
    }
    public function editTeacher($id)
    {
        $this->data['data'] = User::where('id', $id)->with('userAdditionalDetail')->first();
        return view('schoolPortal.teacher_manager', $this->data);
    }
}
