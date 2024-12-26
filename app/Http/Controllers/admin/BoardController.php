<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Board;
use Illuminate\Http\Request;



class BoardController extends Controller
{
    public function boardShow(Request $request,)
    {
        $data = Board::paginate(config('PAGINATION.default'));
        return view('admin.boards.index', ['data' => $data]);
    }

    public function editBoard($id)
    {
        $data = Board::where('id', $id)->first();
        return view('admin.boards.add', ['data' => $data]);
    }
    public function createBoard()
    {
        return view('admin.boards.add');
    }

    public function boardSave(Request $request)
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
        $res = Board::updateOrCreate(['id' => $request->id],   ['name' => $request->name, 'is_active' => $request->is_active]);
        if ($res) {
            return redirect()->route('board.index')->with(['success' => $success]);
        }
        return redirect()->back()->with(['error' => $error]);
    }


    public function boardDelete($id)
    {
        $data = Board::where('id', $id)->first();
        $data->delete();
        return redirect()->route('board.index')->with(['success' => config('constants.FLASH_REC_DELETE_1')]);
    }
}
