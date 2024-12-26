<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use Illuminate\Http\Request;

class ClassController extends Controller
{
    public function classShow(Request $request,)
    {
        $data = SchoolClass::paginate(config('PAGINATION.default'));
        return view('admin.class.index', ['data' => $data]);
    }

    public function editClass($id)
    {
        $data = SchoolClass::where('id', $id)->first();
        return view('admin.class.add', ['data' => $data]);
    }
    public function createClass()
    {
        return view('admin.class.add');
    }

    public function classSave(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'is_active' => 'required|boolean',
        ],['is_active.required' => 'Status field is required']);
        if ($request->id > 0) {
            $success = config('constants.FLASH_REC_UPDATE_1');
            $error = config('constants.FLASH_REC_UPDATE_0');
        } else {
            $success = config('constants.FLASH_REC_ADD_1');
            $error = config('constants.FLASH_REC_ADD_0');
        }
        $res = SchoolClass::updateOrCreate(['id' => $request->id],   ['name' => $request->name, 'is_active' => $request->is_active] );
        if ($res) {
            return redirect()->route('class.index')->with(['success' => $success]);
        }
        return redirect()->back()->with(['error' => $error]);
    }


    public function classDelete($id)
    {
        $data = SchoolClass::where('id', $id)->first();
        $data->delete();
        return redirect()->route('class.index')->with(['success' => config('constants.FLASH_REC_DELETE_1')]);
   
    }
}
