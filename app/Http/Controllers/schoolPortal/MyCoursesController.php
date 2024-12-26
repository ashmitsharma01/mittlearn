<?php

namespace App\Http\Controllers\schoolPortal;

use App\Http\Controllers\Controller;
use App\Models\AccessCode;
use App\Models\AccessCodeLog;
use App\Models\Course;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MyCoursesController extends Controller
{
    //
    public $data = [];

    public function myCourses()
    {
        $this->data['classCourses'] = AccessCode::with('class')
            ->select('class_id')
            ->where('school_id', Auth::id())
            ->groupBy('class_id')
            ->get();
        return view('schoolPortal.myCourses.my-courses', $this->data);
    }
    public function classSubject($id)
    {
        $this->data['classId'] = $id;
        $this->data['accessCodes'] = AccessCode::where('school_id', Auth::id())->where('class_id', $id)->get();

        $subjectIds = [];
        foreach ($this->data['accessCodes'] as $code) {
            $subjectIds = array_merge($subjectIds, explode(',', $code->subject_id));
        }

        $this->data['subjects'] = Subject::whereIn('id', $subjectIds)->get();

        $this->data['totalAccessCodes'] = AccessCode::where('school_id', Auth::id())->where('class_id', $id)->count();
        $this->data['unUsedAccessCodes'] = AccessCode::where('school_id', Auth::id())->where('class_id', $id)->where('user_id', null)->count();
        $this->data['occcupiedAccessCodes'] = AccessCode::where('school_id', Auth::id())->where('class_id', $id)->whereNotNull('user_id')->count();
        $this->data['remainingAccessCodes'] = $this->data['totalAccessCodes'] - $this->data['occcupiedAccessCodes'];
        $this->data['redeemedAccessCode'] = AccessCode::where('school_id', Auth::id())->where('class_id', $id)->whereNotNull('user_id')->with('usedAccessCodes', 'accessCodeLog')->get();
        $this->data['unRedeemedAccessCode'] = AccessCode::where('school_id', Auth::id())->where('class_id', $id)->where('user_id', null)->with('usedAccessCodes', 'accessCodeLog')->get();

        $this->data['users'] = User::where('created_by', Auth::id())->whereHas('studentDetails', function ($query) use ($id) {
            $query->where('class', $id);
        })->whereDoesntHave('accessCodes')->get();
        return view('schoolPortal.myCourses.class-subject', $this->data);
    }
    public function courseListing($id, $class_id)
    {
        $this->data['courseListing'] = Course::with([
            'metadataValues' => function ($query) {
                $query->select('course_id', 'field_name', 'field_value');
            },
            'metadataValues.classInfo', // Include classInfo relationship
        ])
            ->where('category_id', 1)
            ->whereHas('metadataValues', function ($query) use ($id) {
                $query->where('field_name', 'subject')
                    ->where('field_value', $id);
            })
            ->whereHas('metadataValues', function ($query) use ($class_id) {
                $query->where('field_name', 'class')
                    ->where('field_value', $class_id);
            })
            ->get();

        $this->data['totalAccessCodes'] = AccessCode::where('school_id', Auth::id())->where('class_id', $id)->count();
        $this->data['unUsedAccessCodes'] = AccessCode::where('school_id', Auth::id())->where('class_id', $id)->where('user_id', null)->count();
        $this->data['occcupiedAccessCodes'] = AccessCode::where('school_id', Auth::id())->where('class_id', $id)->whereNotNull('user_id')->count();
        $this->data['remainingAccessCodes'] = $this->data['totalAccessCodes'] - $this->data['occcupiedAccessCodes'];
        $this->data['redeemedAccessCode'] = AccessCode::where('school_id', Auth::id())->with('usedAccessCodes')->where('class_id', $id)->get();
        $this->data['id'] = $id;

        // return $this->data['courseListing'];
        return view('schoolPortal.myCourses.course-listing', $this->data);
    }
    public function classAccessCodeView($id)
    {
        $this->data['accessCodes'] = AccessCode::where('school_id', Auth::id())->where('class_id', $id)->get();

        $this->data['totalAccessCodes'] = AccessCode::where('school_id', Auth::id())->where('class_id', $id)->get();
        $this->data['unUsedAccessCodes'] = AccessCode::where('school_id', Auth::id())->where('class_id', $id)->where('user_id', null)->count();
        $this->data['occcupiedAccessCodes'] = AccessCode::where('school_id', Auth::id())->where('class_id', $id)->whereNotNull('user_id')->count();
        $this->data['remainingAccessCodes'] = AccessCode::where('school_id', Auth::id())->where('class_id', $id)->where('user_id',null)->get();
        $this->data['redeemedAccessCode'] = AccessCode::where('school_id', Auth::id())->where('class_id', $id)->whereNotNull('user_id')->with('usedAccessCodes', 'accessCodeLog')->get();
        $this->data['unRedeemedAccessCode'] = AccessCode::where('school_id', Auth::id())->where('class_id', $id)->where('user_id', null)->with('usedAccessCodes', 'accessCodeLog')->get();
        $this->data['users'] = User::where('created_by', Auth::id())->whereHas('studentDetails', function ($query) use ($id) {
            $query->where('class', $id);
        })->whereDoesntHave('accessCodes')->get();
        return view('schoolPortal.myCourses.access-code', $this->data);
    }
    public function assignAccessCodes(Request $request)
    {
        // Validate the incoming request
        $validated = $request->validate([
            'data' => 'required|array',
            'data.*.user_id' => 'required|integer|exists:users,id',
            'data.*.access_code' => 'required|string|exists:access_codes,access_code',
        ]);

        // Access the data
        $accessCodeData = $request['data'];

        // Loop through and assign each access code
        foreach ($accessCodeData as $item) {
            $userId = $item['user_id'];
            $accessCode = $item['access_code'];

            // Find the access code and update the user_id
            $accessCodeRecord = AccessCode::where('access_code', $accessCode)->first();

            if ($accessCodeRecord && !$accessCodeRecord->user_id) {
                $accessCodeRecord->user_id = $userId;
                $accessCodeRecord->status = 'active';
                $accessCodeRecord->save();

                // Log the action in accessCodeRecordLog
                AccessCodeLog::create([
                    'user_id' => $userId,
                    'title' => 'Access Code Activated',
                    'action_as' => 'user_access_code_actived_by_school',
                    'action_by' => auth()->id(),
                    'json_data' => json_encode([
                        $accessCodeRecord,
                    ]),
                ]);
            }
        }

        // Return a success response
        return response()->json([
            'success' => true,
            'message' => 'Access codes assigned successfully.',
        ]);
    }

    public function coursesDetails()
    {
        return view('schoolPortal.myCourses.courses-details');
    }
}
