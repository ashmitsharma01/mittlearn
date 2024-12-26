<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseController;
use App\Http\Requests\ContentFolderStoreFileRequest;
use App\Http\Requests\GetAccessCodeRequest;
use App\Http\Requests\SchoolDetailUpdateRequest;
use App\Http\Requests\StudentAddEditRequest;
use App\Http\Requests\TeacherAddEditRequest;
use App\Http\Requests\UserActiveInactiveRequest;
use App\Models\AccessCode;
use App\Models\AccessCodeLog;
use App\Models\City;
use App\Models\Classes;
use App\Models\Course;
use App\Models\MediaFiles;
use App\Models\MediaFolder;
use App\Models\SchoolAssignedClass;
use App\Models\Schools;
use App\Models\StudentDetails;
use App\Models\Subject;
use App\Models\User;
use App\Models\UserAdditionalDetail;
use App\Models\UserLog;
use App\Models\UserRole;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class SchoolPortalApiController extends BaseController
{
    public $data = [];
    public function dashboard(Request $request)
    {
        try {
            $students = User::where('created_by', Auth::id())->with(['userAdditionalDetail'])
                ->whereHas('userAdditionalDetail', function ($query) {
                    $query->where('role', 'school_student')->where('status', 1);
                })->count();
            $teachers = User::where('created_by', Auth::id())->with('userAdditionalDetail')
                ->whereHas('userAdditionalDetail', function ($query) {
                    $query->where('role', 'school_teacher')->where('status', 1);
                })->count();
            $classes = SchoolAssignedClass::where('school_id', $request->school_id)->with('class')->get();
            return $this->sendSuccess(compact('students', 'teachers', 'classes'), config('constants.API_MSG.REC_FETCHED_SUCCESS'));
        } catch (Exception $e) {
            return $this->sendError(config('constants.API_MSG.SERVER_ERROR'), $e->getMessage(), 406);
        }
    }

    public function studentAddEdit(StudentAddEditRequest $request)
    {
        try {
            // dd($request->all());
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
                if ($request->id) {
                    return $this->sendError(config('constants.API_MSG.REC_UPDATE_FAILED'));
                } else {
                    return $this->sendError(config('constants.API_MSG.REC_ADD_FAILED'));
                }
            }

            $userRole = UserRole::updateOrCreate(
                ['user_id' => $user->id],
                ['role_slug' => 'school_student']
            );

            if (!$userRole) {
                if ($request->id) {
                    return $this->sendError(config('constants.API_MSG.REC_UPDATE_FAILED'));
                } else {
                    return $this->sendError(config('constants.API_MSG.REC_ADD_FAILED'));
                }
            }

            $admissionDate = Carbon::parse($request->admission_date)->format('Y-m-d');
            $dob = Carbon::parse($request->dob)->format('Y-m-d');

            $studentDetail = StudentDetails::updateOrCreate(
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

            if (!$studentDetail) {
                if ($request->id) {
                    return $this->sendError(config('constants.API_MSG.REC_UPDATE_FAILED'));
                } else {
                    return $this->sendError(config('constants.API_MSG.REC_ADD_FAILED'));
                }
            }

            $userAddtionalDetail = UserAdditionalDetail::updateOrCreate(
                [
                    'user_id' => $request->id,
                ],
                [
                    'role' => 'school_student',
                    'user_id' => $user->id,
                    'admission_no' => $request->admission_no,
                ]
            );

            if (!$userAddtionalDetail) {
                if ($request->id) {
                    return $this->sendError(config('constants.API_MSG.REC_UPDATE_FAILED'));
                } else {
                    return $this->sendError(config('constants.API_MSG.REC_ADD_FAILED'));
                }
            }

            if ($request->id) {
                return $this->sendSuccess([], config('constants.API_MSG.REC_UPDATE_SUCCESS'));
            } else {
                return $this->sendSuccess([], config('constants.API_MSG.REC_ADD_SUCCESS'));
            }
        } catch (Exception $e) {
            return $this->sendError(config('constants.API_MSG.SERVER_ERROR'), $e->getMessage(), 406);
        }
    }

    public function teacherAddEdit(TeacherAddEditRequest $request)
    {
        try {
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
                if ($request->id) {
                    return $this->sendError(config('constants.API_MSG.REC_UPDATE_FAILED'));
                } else {
                    return $this->sendError(config('constants.API_MSG.REC_ADD_FAILED'));
                }
            }

            $userRole = UserRole::updateOrCreate(
                ['user_id' => $user->id],
                ['role_slug' => 'school_teacher']
            );

            if (!$userRole) {
                if ($request->id) {
                    return $this->sendError(config('constants.API_MSG.REC_UPDATE_FAILED'));
                } else {
                    return $this->sendError(config('constants.API_MSG.REC_ADD_FAILED'));
                }
            }

            $dob = Carbon::parse($request->dob)->format('Y-m-d');

            $userAddtionalDetail = UserAdditionalDetail::updateOrCreate(
                [
                    'user_id' => $request->id,
                ],
                [
                    'role' => 'school_teacher',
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

            if (!$userAddtionalDetail) {
                if ($request->id) {
                    return $this->sendError(config('constants.API_MSG.REC_UPDATE_FAILED'));
                } else {
                    return $this->sendError(config('constants.API_MSG.REC_ADD_FAILED'));
                }
            }

            if ($request->id) {
                return $this->sendSuccess([], config('constants.API_MSG.REC_UPDATE_SUCCESS'));
            } else {
                return $this->sendSuccess([], config('constants.API_MSG.REC_ADD_SUCCESS'));
            }
        } catch (Exception $e) {
            return $this->sendError(config('constants.API_MSG.SERVER_ERROR'), $e->getMessage(), 406);
        }
    }

    public function studentManager(Request $request)
    {
        try {
            $classes = SchoolAssignedClass::where('school_id', $request->school_id)->with('class')->get();

            $studentsQuery = User::where('created_by', Auth::id())->with(['userAdditionalDetail', 'studentDetails'])
                ->whereHas('userAdditionalDetail', function ($query) {
                    $query->where('role', 'school_student');
                })->orderBy('created_at', 'DESC');

            if ($request->status == 'active') {
                $studentsQuery->where('status', 1);
            } else if ($request->status == 'inactive') {
                $studentsQuery->where('status', 0);
            }

            $students = $studentsQuery->paginate(config('constants.PAGINATION.api'));

            return $this->sendSuccess(compact('classes', 'students'), config('constants.API_MSG.REC_FETCHED_SUCCESS'));
        } catch (Exception $e) {
            return $this->sendError(config('constants.API_MSG.SERVER_ERROR'), $e->getMessage(), 406);
        }
    }

    public function teacherManager(Request $request)
    {
        try {
            $teachersQuery = User::where('created_by', Auth::id())->with('userAdditionalDetail')
                ->whereHas('userAdditionalDetail', function ($query) {
                    $query->where('role', 'school_teacher');
                })->orderBy('created_at', 'DESC');

            if ($request->status == 'active') {
                $teachersQuery->where('status', 1);
            } else if ($request->status == 'inactive') {
                $teachersQuery->where('status', 0)->orderBy('created_at', 'DESC')->paginate(config('constants.PAGINATION.api'));
            }
            $teachers = $teachersQuery->paginate(config('constants.PAGINATION.api'));

            foreach ($teachers as $teacher) {
                $userAdditionalDetail = $teacher->userAdditionalDetail;
                $assignedClassIds = explode(',', $userAdditionalDetail->assigned_classes);
                $assignedSubjectIds = explode(',', $userAdditionalDetail->assigned_subjects);
                $assignedClasses = Classes::whereIn('id', $assignedClassIds)->get();
                $assignedSubjects = Subject::whereIn('id', $assignedSubjectIds)->get();
                $userAdditionalDetail->assigned_classes = $assignedClasses;
                $userAdditionalDetail->assigned_subjects = $assignedSubjects;
            }

            return $this->sendSuccess(compact('teachers'), config('constants.API_MSG.REC_FETCHED_SUCCESS'));
        } catch (Exception $e) {
            return $this->sendError(config('constants.API_MSG.SERVER_ERROR'), $e->getMessage(), 406);
        }
    }

    public function userActiveInactive(UserActiveInactiveRequest $request)
    {
        try {
            $action_date = Carbon::parse($request->date)->format('Y-m-d');
            $user = User::where('id', $request->user_id)->first();
            if ($user) {
                $userJson = $user->toJson();
                $userlog = UserLog::create([
                    'user_id' => $user->id,
                    'updated_by' => Auth::id(),
                    'title' => 'User Updated',
                    'uri' => $request->getBaseUrl(),
                    'action_as' => ($user->status == 1) ? 'user_inactive' : 'user_active',
                    'action_date' => $action_date,
                    'json_data' => $userJson,
                    'log_type' => 'user_update',
                    'log_date' => now(),
                ]);
                $user->status = ($user->status == 1) ? 0 : 1;
                $user->save(['status']);
                if ($userlog) {
                    return $this->sendSuccess([], config('constants.API_MSG.REC_UPDATE_SUCCESS'));
                }
            } else {
                return $this->sendError(config('constants.API_MSG.REC_NOT_FOUND'), 406);
            }
        } catch (Exception $e) {
            return $this->sendError(config('constants.API_MSG.SERVER_ERROR'), $e->getMessage(), 406);
        }
    }
    public function userActiveInactiveLog(Request $request)
    {
        try {
            $userlogs = UserLog::where('user_id', $request->user_id)->get();
            if (!$userlogs->isEmpty()) {
                return $this->sendSuccess(compact('userlogs'), config('constants.API_MSG.REC_FETCHED_SUCCESS'));
            } else {
                return $this->sendError(config('constants.API_MSG.REC_NOT_FOUND'), 406);
            }
        } catch (Exception $e) {
            return $this->sendError(config('constants.API_MSG.SERVER_ERROR'), $e->getMessage(), 406);
        }
    }
    public function schoolDetails(Request $request)
    {
        try {
            $user = User::where('id', $request->user_id)->get();
            $school = Schools::where('user_id', $request->user_id)->get();
            $additional_data = UserAdditionalDetail::where('user_id', $request->user_id)->get();
            if (!$user->isEmpty() && !$school->isEmpty() && !$additional_data->isEmpty()) {
                return $this->sendSuccess(compact('school', 'additional_data', 'user'), config('constants.API_MSG.REC_FETCHED_SUCCESS'));
            } else {
                return $this->sendError(config('constants.API_MSG.REC_NOT_FOUND'), 406);
            }
        } catch (Exception $e) {
            return $this->sendError(config('constants.API_MSG.SERVER_ERROR'), $e->getMessage(), 406);
        }
    }
    public function schoolDetailsUpdate(SchoolDetailUpdateRequest $request)
    {
        try {
            $user = auth()->user();
            if ($user && $user->image && Storage::disk('public')->exists('uploads/user/profile_image/' . $user->image)) {
                Storage::disk('public')->delete('uploads/user/profile_image/' . $user->image);
            }

            $profileImage = $request->file('profile_image');
            $extension = $profileImage->getClientOriginalExtension();
            $fileName = time() . '.' . $extension;
            $filePath = 'uploads/user/profile_image/' . $fileName;
            Storage::disk('public')->put($filePath, file_get_contents($profileImage));
            $user->image = $fileName;
            $user->save();

            $schoolDetails = UserAdditionalDetail::where('user_id', $user->id)->first();
            $schoolTableDetails = Schools::where('user_id', $user->id)->first();
            if (!$schoolDetails) {
                return $this->sendError(config('constants.API_MSG.REC_NOT_FOUND'), 406);
            }
            if (!$schoolTableDetails) {
                return $this->sendError(config('constants.API_MSG.REC_NOT_FOUND'), 406);
            }
            if ($schoolDetails) {
                $schoolDetails->website = $request->website;
                $schoolDetails->decision_maker = $request->decision_maker;
                $schoolDetails->decision_maker_mobile_no = $request->decision_maker_mobile_no;
                $schoolDetails->school_medium = $request->school_medium;
                $schoolDetails->strength = $request->strength;
                $schoolDetails->save();
            }
            if ($schoolTableDetails) {
                $schoolTableDetails->postal_code = $request->postal_code;
                $schoolTableDetails->state = $request->state;
                $schoolTableDetails->city = $request->city;
                $schoolTableDetails->address = $request->address;
                $schoolTableDetails->save();
            }
            return $this->sendSuccess(['filePath' => asset('storage/' . $filePath)], config('constants.API_MSG.REC_UPDATE_SUCCESS'));
        } catch (Exception $e) {
            return $this->sendError(config('constants.API_MSG.SERVER_ERROR'), $e->getMessage(), 406);
        }
    }

    public function getAccessCodes(GetAccessCodeRequest $request)
    {
        try {
            $userId = auth()->id();
            $query = AccessCode::with('user')->where('school_id', $userId);

            if ($request->board_id) {
                $query = $query->where('board_id', $request->board_id);
            }

            if ($request->medium_id) {
                $query = $query->where('medium_id', $request->medium_id);
            }

            if (isset($request->class_id) && $request->class_id) {
                $query = $query->where('class_id', $request->class_id);
            }

            $this->data['accessCode'] = $query->orderBy('created_at', 'DESC')->paginate(config('PAGINATION.api'));

            if (!$this->data['accessCode']->isEmpty()) {
                return $this->sendSuccess($this->data, config('constants.API_MSG.REC_FETCHED_SUCCESS'));
            } else {
                return $this->sendError(config('constants.API_MSG.REC_NOT_FOUND'), 406);
            }
        } catch (Exception $e) {
            return $this->sendError(config('constants.API_MSG.SERVER_ERROR'), $e->getMessage(), 406);
        }
    }

    public function myCourses()
    {
        try {
            $this->data['myCourses'] = AccessCode::with('class')
                ->select('class_id')
                ->where('school_id', Auth::id())
                ->groupBy('class_id')
                ->get();

            if (!$this->data['myCourses']->isEmpty()) {
                return $this->sendSuccess($this->data, config('constants.API_MSG.REC_FETCHED_SUCCESS'));
            } else {
                return $this->sendError(config('constants.API_MSG.REC_NOT_FOUND'), 406);
            }
        } catch (Exception $e) {
            return $this->sendError(config('constants.API_MSG.SERVER_ERROR'), $e->getMessage(), 406);
        }
    }

    public function classSubject(Request $request)
    {
        try {
            $this->data['classId'] = $request->class_id;
            $accessCodes = AccessCode::where('school_id', auth()->id())->where('class_id', $request->class_id)->get();
            $this->data['accessCodesCount'] = AccessCode::where('school_id', auth()->id())->where('class_id', $request->class_id)->count();
            $subjectIds = [];
            foreach ($accessCodes as $code) {
                $subjectIds = array_merge($subjectIds, explode(',', $code->subject_id));
            }
            $this->data['subjects'] = Subject::whereIn('id', $subjectIds)->get();

            if (!$this->data['subjects']->isEmpty()) {
                return $this->sendSuccess($this->data, config('constants.API_MSG.REC_FETCHED_SUCCESS'));
            } else {
                return $this->sendError(config('constants.API_MSG.REC_NOT_FOUND'), 406);
            }
        } catch (Exception $e) {
            return $this->sendError(config('constants.API_MSG.SERVER_ERROR'), $e->getMessage(), 406);
        }
    }


    public function courseListing(Request $request)
    {
        try {
            $subject_id = $request->subject_id;
            $class_id = $request->class_id;
            $this->data['totalAccessCodes'] = AccessCode::where('school_id', auth()->id())->where('class_id', $class_id)->count();
            $this->data['unUsedAccessCodes'] = AccessCode::where('school_id', auth()->id())->where('class_id', $class_id)->where('user_id', null)->count();
            $this->data['occcupiedAccessCodes'] = AccessCode::where('school_id', auth()->id())->where('class_id', $class_id)->whereNotNull('user_id')->count();
            $this->data['remainingAccessCodes'] =  $this->data['totalAccessCodes'] -   $this->data['occcupiedAccessCodes'];

            $this->data['courseListing'] = Course::with([
                'metadataValues' => function ($query) {
                    $query->select('course_id', 'field_name', 'field_value');
                },
                'metadataValues.classInfo'
            ])
                ->where('category_id', 1)
                ->whereHas('metadataValues', function ($query) use ($subject_id) {
                    $query->where('field_name', 'subject')
                        ->where('field_value', $subject_id);
                })
                ->whereHas('metadataValues', function ($query) use ($class_id) {
                    $query->where('field_name', 'class')
                        ->where('field_value', $class_id);
                })
                ->get();
            $this->data['redeemedAccessCode'] = AccessCode::where('school_id', auth()->id())->with('usedAccessCodes')->where('class_id', $class_id)->get();

            if (!$this->data['courseListing']->isEmpty()) {
                return $this->sendSuccess($this->data, config('constants.API_MSG.REC_FETCHED_SUCCESS'));
            } else {
                return $this->sendError(config('constants.API_MSG.REC_NOT_FOUND'), 406);
            }
        } catch (Exception $e) {
            return $this->sendError(config('constants.API_MSG.SERVER_ERROR'), $e->getMessage(), 406);
        }
    }


    public function assiginAccessCode(Request $request)
    {
        try {
            $this->data['accessCode'] = $request->access_code;
            $this->data['userId'] = $request->user_id;
            $accessCode = AccessCode::where('school_id', auth()->id())->where('access_code', $request->access_code)->first();
            if ($accessCode) {
                $statusUpdated = $accessCode->update([
                    'user_id' => $request->user_id,
                    'status' => 'active',
                ]);
                AccessCodeLog::create([
                    'user_id' => $request->user_id,
                    'title' => 'Access Code Activated',
                    'action_as' => 'user_access_code_active',
                    'action_by' => auth()->id(),
                    'json_data' => json_encode([
                        $accessCode,
                    ]),
                ]);
            } else {
                return $this->sendError(config('constants.API_MSG.REC_NOT_FOUND'), 406);
            }

            if ($statusUpdated) {
                return $this->sendSuccess($this->data, config('constants.API_MSG.REC_UPDATE_SUCCESS'));
            } else {
                return $this->sendError(config('constants.API_MSG.REC_UPDATE_FAILED'), 406);
            }
        } catch (Exception $e) {
            return $this->sendError(config('constants.API_MSG.SERVER_ERROR'), $e->getMessage(), 406);
        }
    }



    public function schoolContentFolderListing(Request $request)
    {
        try {
            $this->data['folderListing'] = MediaFolder::where('parent_id', Auth::id())->withCount('fileCount')->get();
            $this->data['classCourses'] = AccessCode::with('class')
                ->select('class_id')
                ->where('school_id', Auth::id())
                ->groupBy('class_id')
                ->get();

            if ($this->data['folderListing']) {
                return $this->sendSuccess([$this->data], config('constants.API_MSG.REC_FETCHED_SUCCESS'));
            } else {
                return $this->sendError(config('constants.API_MSG.REC_NOT_FOUND'), 406);
            }
        } catch (Exception $e) {
            return $this->sendError(config('constants.API_MSG.SERVER_ERROR'), $e->getMessage(), 406);
        }
    }


    public function createFolder(Request $request)
    {
        try {
            $folder = new MediaFolder;
            $folder->folder_name = $request->folder_name;
            $folder->folder_color = $request->folder_color;
            $folder->parent_id = Auth::id();
            $folder->folder_icon = 'frontend/images/folder-yellow.svg';
            $folder->save();
            if ($folder) {
                return $this->sendSuccess([], config('constants.API_MSG.REC_ADD_SUCCESS'));
            } else {
                return $this->sendError(config('constants.API_MSG.REC_ADD_FAILED'), 406);
            }
        } catch (Exception $e) {
            return $this->sendError(config('constants.API_MSG.SERVER_ERROR'), $e->getMessage(), 406);
        }
    }

    public function schoolFolderContentView(Request $request)
    {
        try {
            $this->data['folder'] = MediaFolder::find($request->folder_id);
            $this->data['contentFolderView'] = MediaFiles::where('type', 'content_upload')->where('tbl_id', $request->folder_id)->get();
            if ($this->data['contentFolderView']) {
                return $this->sendSuccess([$this->data], config('constants.API_MSG.REC_FETCHED_SUCCESS'));
            }
        } catch (Exception $e) {
            return $this->sendError(config('constants.API_MSG.SERVER_ERROR'), $e->getMessage(), 406);
        }
    }



    public function storeFile(ContentFolderStoreFileRequest $request)
    {
        try {
            $file = $request->file('file');
            // dd($file);
            $extension = $file->getClientOriginalExtension();
            $imageMimeTypes = ['jpg', 'jpeg', 'png', 'bmp', 'gif', 'svg'];
            if (in_array($extension, $imageMimeTypes)) {
                $compressedImagePath = storage_path('app/public/uploads/media-files/' . time() . '.' . $extension);
                compressImage($file, $compressedImagePath);

                $fileName = basename($compressedImagePath);
                $path = 'uploads/media-files/' . $fileName;
            } else {
                $fileName = time() . '.' . $extension;
                $path = Storage::disk('public')->put('uploads/media-files/' . $fileName, file_get_contents($file));
            }

            if ($path) {
                $mediaFile = new MediaFiles();
                $mediaFile->tbl_id = $request->folder_id;
                $mediaFile->type = 'content_upload';
                $mediaFile->attachment_file = $fileName;
                $mediaFile->original_name = $file->getClientOriginalName();
                $mediaFile->file_extension = $extension;
                $mediaFile->file_size = $file->getSize();
                $mediaFile->mime_type = $file->getMimeType();
                $mediaFile->uploaded_by = Auth::id();
                $mediaFile->save();

                return $this->sendSuccess([], config('constants.API_MSG.REC_ADD_SUCCESS'));
            } else {
                return $this->sendError(config('constants.API_MSG.REC_ADD_FAILED'), 406);
            }
        }catch (Exception $e) {
            return $this->sendError(config('constants.API_MSG.SERVER_ERROR'), $e->getMessage(), 406);
        }
    }



    public function contentFolderDelete(Request $request)
    {
        try {
            $folder = MediaFolder::find($request->folder_id);
            if (!$folder) {
                return $this->sendError(config('constants.API_MSG.REC_NOT_FOUND'), 406);
            }

            $fileName = MediaFiles::where('tbl_id', $request->folder_id)->where('type', 'content_upload')->first();
            if ($fileName) {
                if (Storage::disk('public')->exists('uploads/media-files/' . $fileName->attachment_file)) {
                    Storage::disk('public')->delete('uploads/media-files/' . $fileName->attachment_file);
                }
                $fileName->delete();
            }
            $folder->delete();
            return $this->sendSuccess([$this->data], config('constants.API_MSG.REC_DELETE_SUCCESS'));
        } catch (Exception $e) {
            return $this->sendError(config('constants.API_MSG.SERVER_ERROR'), $e->getMessage(), 406);
        }
    }


    public function fileDelete(Request $request)
    {
        try {
            $file = MediaFiles::where('id', $request->file_id)->where('type', 'content_upload')->first();

            if ($file) {
                if (Storage::disk('public')->exists('uploads/media-files/' . $file->attachment_file)) {
                    Storage::disk('public')->delete('uploads/media-files/' . $file->attachment_file);
                }
                $file->delete();

                return $this->sendSuccess([], config('constants.API_MSG.REC_DELETE_SUCCESS'));
            } else {
                return $this->sendError(config('constants.API_MSG.REC_REMOVE_FAILED'), 406);
            }
        } catch (Exception $e) {
            return $this->sendError(config('constants.API_MSG.SERVER_ERROR'), $e->getMessage(), 406);
        }
    }
}
