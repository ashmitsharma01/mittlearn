<?php

namespace App\Http\Controllers\schoolPortal;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Models\AccessCode;
use App\Models\SchoolClass;
use App\Models\User;


class DashboardController extends Controller
{
    public $data = [];
    public function dashboard(Request $request)
    {
        $this->data['students'] = User::where('created_by', Auth::id())->with(['userAdditionalDetail'])
            ->whereHas('userAdditionalDetail', function ($query) {
                $query->where('role', 'user');
            })->count();
        $this->data['teachers'] = User::where('created_by', Auth::id())->with('userAdditionalDetail')
            ->whereHas('userAdditionalDetail', function ($query) {
                $query->where('role', 'teacher');
            })->count();
        $this->data['classes'] = SchoolClass::all();

        $this->data['accessCodesClasses'] = AccessCode::where('school_id', Auth::id())->with('class')->select('class_id')
            ->selectRaw('count(*) as total_codes')
            ->selectRaw('count(case when user_id is not null then 1 end) as used_codes')
            ->selectRaw('count(case when user_id is null then 1 end) as unused_codes')
            ->groupBy('class_id')
            ->orderBy('class_id', 'asc')
            ->get();

        return view('schoolPortal.dashboard', $this->data);
    }
}
