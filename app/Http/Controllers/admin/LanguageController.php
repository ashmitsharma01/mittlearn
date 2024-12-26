<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Language;
use Illuminate\Http\Request;

class LanguageController extends Controller
{
    public function languageShow(Request $request,)
    {
        $data = Language::paginate(config('PAGINATION.default'));
        return view('admin.language.index', ['data' => $data]);
    }

    public function editLanguage($id)
    {
        $data = Language::where('id', $id)->first();
        return view('admin.language.add', ['data' => $data]);
    }
    public function createLanguage()
    {
        return view('admin.language.add');
    }

    public function languageSave(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'is_active' => 'required|boolean',
        ], ['is_active.required' => 'Status field is required']);
        if ($request->id > 0) {
            $success = config('constants.FLASH_REC_UPDATE_1');
            $error = config('constants.FLASH_REC_UPDATE_0');
        } else {
            $success = config('constants.FLASH_REC_ADD_1');
            $error = config('constants.FLASH_REC_ADD_0');
        }
        $res = Language::updateOrCreate(['id' => $request->id],   ['name' => $request->name, 'is_active' => $request->is_active]);
        if ($res) {
            return redirect()->route('language.index')->with(['success' => $success]);
        }
        return redirect()->back()->with(['error' => $error]);
    }


    public function languageDelete($id)
    {
        $data = Language::where('id', $id)->first();
        $data->delete();
        return redirect()->route('language.index')->with(['success' => config('constants.FLASH_REC_DELETE_1')]);
    }
}
