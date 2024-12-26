<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\LessonNumber;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    public function lessonNumberShow(Request $request,)
    {
        $data = LessonNumber::paginate(config('PAGINATION.default'));
        return view('admin.lessonNumber.index', ['data' => $data]);
    }

    public function editLessonNumber($id)
    {
        $data = LessonNumber::where('id', $id)->first();
        return view('admin.lessonNumber.add', ['data' => $data]);
    }
    public function createLessonNumber()
    {
        return view('admin.lessonNumber.add');
    }

    public function lessonNumberSave(Request $request)
    {
        $request->validate([
            'number' => 'required|numeric',
            'is_active' => 'required|boolean',
        ], ['is_active.required' => 'Status field is required']);
        if ($request->id > 0) {
            $success = config('constants.FLASH_REC_UPDATE_1');
            $error = config('constants.FLASH_REC_UPDATE_0');
        } else {
            $success = config('constants.FLASH_REC_ADD_1');
            $error = config('constants.FLASH_REC_ADD_0');
        }
        $res = LessonNumber::updateOrCreate(['id' => $request->id],   ['number' => $request->number, 'is_active' => $request->is_active]);
        if ($res) {
            return redirect()->route('lesson.index')->with(['success' => $success]);
        }
        return redirect()->back()->with(['error' => $error]);
    }


    public function lessonNumberDelete($id)
    {
        $data = LessonNumber::where('id', $id)->first();
        $data->delete();
        return redirect()->route('lesson.index')->with(['success' => config('constants.FLASH_REC_DELETE_1')]);
    }
}
