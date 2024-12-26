<?php

namespace App\Http\Controllers\admin;

use App\Exports\SchoolAccessCodeExport;
use App\Http\Controllers\Controller;
use App\Models\AccessCode;
use App\Models\Board;
use App\Models\Classes;
use App\Models\Medium;
use App\Models\Role;
use App\Models\SchoolAssignedClass;
use App\Models\Schools;
use App\Models\User;
use App\Models\UserAdditionalDetail;
use App\Models\UserRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Response;
use Maatwebsite\Excel\Facades\Excel;

class SchoolController extends Controller
{
    public $data = [];
    public function schoolList()
    {
        try {
            $this->data['SchoolList'] = Schools::orderByRaw('is_verified_by_admin = 0 DESC')->with('userSchool')->paginate(config('constants.PAGINATION.default'));
            return view('admin.schoolManagement.school-list', $this->data);
        } catch (\Exception $e) {
            return redirect()->back()->with(['error' => config('constants.FLASH_TRY_CATCH')]);
        }
    }
    public function schoolVerify($id)
    {
        try {
            $school = Schools::find($id);
            if (!$school) {
                return redirect()->back()->with(['error' => config('constants.FLASH_INVALID_PARAMS')]);
            }
            $school->is_varified_by = 1;
            $school->is_verified_by_admin = Auth::id();
            $school->save();

            return redirect()->back()->with(['success' => config('constants.FLASH_EMAIL_VERIFY_2')]);
        } catch (\Exception $e) {
            return redirect()->back()->with(['error' => config('constants.FLASH_TRY_CATCH')]);
        }
    }
    public function schoolEdit($id)
    {
        try {
            $this->data['school'] = Schools::find($id);
            $this->data['users'] = User::pluck('name', 'id')->toArray();
            $this->data['userData'] = User::with('userAdditionalDetail', 'schoolDetails')->first();
            $this->data['roles'] = Role::pluck('role_name', 'id')->toArray();
            $this->data['boards'] = Board::pluck('name', 'id')->toArray();
            $this->data['mediums'] = Medium::pluck('name', 'id')->toArray();
            $this->data['classes'] = Classes::pluck('name', 'id')->toArray();
            $this->data['userId'] = User::where('id', $this->data['school']->id)->first();
            return view('admin.schoolManagement.edit-form', $this->data);
        } catch (\Exception $e) {
            return redirect()->back()->with(['error' => config('constants.FLASH_TRY_CATCH')]);
        }
    }
    public function schoolUpdate(Request $request)
    {
        $user = User::find($request->id);
        $schoolId = Schools::where('id', $user->id)->first();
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

        try {

            $user = User::updateOrCreate(
                [
                    'id' => $request->id,
                ],
                [
                    'name' => $request->name,
                    'email' => $request->email,
                    'password' => isset($user->password) ? $user->password : Hash::make('Mitt@123'),
                ]
            );
            if (!$user) {
                return redirect()->back()->with(['error' => config('constants.API_MSG.REC_ADD_FAILED')]);
            }
            $userrole = UserRole::updateOrCreate(
                ['user_id' => $user->id],
                // ['role_slug' => $role_selected]
            );
            if (!$userrole) {
                return redirect()->back()->with(['error' => config('constants.API_MSG.REC_ADD_FAILED')]);
            }

            $school = Schools::updateOrCreate(
                [
                    'id' => $schoolId->id,
                ],
                [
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
                    ['school_id' => $schoolId->id, 'class_id' => $value],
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
                    'user_id' => $user->id,
                ],
                [
                    // 'role' => $role_selected,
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

            return redirect()->back()->with(['success' => config('constants.FLASH_REC_UPDATE_1')]);
        } catch (\Exception $e) {
            // Optionally, add the exception message to the session to display it
            return redirect()->back()->with(['error' => config('constants.FLASH_TRY_CATCH')]);
        }
    }
    public function schoolAccessCode($id)
    {
        $this->data['school'] = Schools::find($id);
        $this->data['accessCodes'] = AccessCode::with(['board', 'class', 'medium', 'usedBy'])
            ->where('school_id', $this->data['school']->id)
            ->get()
            ->groupBy('class_id');

        return view('admin.schoolManagement.school-access-code', $this->data);
    }
    public function exportExcel($classId)
    {
        $accessCodes = AccessCode::with(['board', 'class', 'medium', 'usedBy', 'school'])
            ->where('class_id', $classId)
            ->get();

        $file = Excel::raw(new SchoolAccessCodeExport($accessCodes), \Maatwebsite\Excel\Excel::XLSX);

        return Response::make($file, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="access_codes.xlsx"',
        ]);
    }

    // Export as CSV
    public function exportCSV($classId)
    {
        $accessCodes = AccessCode::with(['board', 'class', 'medium', 'usedBy', 'school'])
            ->where('class_id', $classId)
            ->get();
        // return Excel::download(new SchoolAccessCodeExport($accessCodes), 'access_codes.csv');

        $file = Excel::raw(new SchoolAccessCodeExport($accessCodes), \Maatwebsite\Excel\Excel::CSV);
        // Return the file with custom headers using Response::download()
        return Response::make($file, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="access_codes.csv"',
        ]);
    }

    // Export for Print (view)
    public function exportPrint($classId)
    {
        // Fetch data for the given classId
        $accessCodes = AccessCode::with(['board', 'class', 'medium', 'usedBy', 'school'])
            ->where('class_id', $classId)
            ->get();

        // Return print-friendly view
        return view('admin.schoolManagement.print_access_code', ['accessCodes' => $accessCodes]);
    }
    public function schoolAccessDeleted($id)
    {
        try {
            $accessCodeDelete = AccessCode::find($id);
            $accessCodeDelete->delete();
            return redirect()->back()->with(['success' => config('constants.FLASH_REC_DELETE_1')]);
        } catch (\Exception $e) {
            return redirect()->back()->with(['error' => config('constants.FLASH_TRY_CATCH')]);
        }
    }
}
