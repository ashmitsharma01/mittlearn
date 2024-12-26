<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Board;
use App\Models\BookSeries;
use App\Models\Medium;
use App\Models\Planner;
use App\Models\SchoolClass;
use Illuminate\Http\Request;

class PlannerController extends Controller
{
    public $data = [];


    public function index()
    {
        $data = Planner::with('board')->paginate(config('PAGINATION.default'));
        return view('admin.plannerManagement.index', ['data' => $data]);
    }


    public function create()
    {
        $this->data['boards'] = Board::where('is_active', '1')->pluck('name', 'id');
        $this->data['mediums'] = Medium::where('is_active', '1')->pluck('name', 'id');
        $this->data['classes'] = SchoolClass::where('is_active', '1')->pluck('name', 'id');
        $this->data['series'] = BookSeries::where('is_active', '1')->pluck('name', 'id');
        return view('admin.plannerManagement.add', $this->data);
    }



    public function plannerSave(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'board_id' => 'required',
            'medium_id' => 'required',
            'series_id' => 'required',
            'class_id' => 'required',
            'chapter_title' => 'required',
            'allotted_days' => 'required',
            'start_date' => 'required|date',
            'completion_date' => 'required|date',
            'total_periods' => 'required',
        ]);


        if ($request->id > 0) {
            $success = config('constants.FLASH_REC_UPDATE_1');
            $error = config('constants.FLASH_REC_UPDATE_0');
        } else {
            $success = config('constants.FLASH_REC_ADD_1');
            $error = config('constants.FLASH_REC_ADD_0');
        }

        $res = Planner::updateOrCreate(
            ['id' => $request->id],
            [
                'board_id' => $request->board_id,
                'medium_id' => $request->medium_id,
                'series_id' => $request->series_id,
                'class_id' => $request->class_id,
                'chapter_title' => $request->chapter_title,
                'allotted_days' => $request->allotted_days,
                'start_date' => $request->start_date,
                'completion_date' => $request->completion_date,
                'total_periods' => $request->total_periods,
            ]
        );
        if ($res) {
            return redirect()->route('planner.create')->with(['success' => $success]);
        }
        return redirect()->back()->with(['error' => $error]);
    }

    public function plannerEdit($id)
    {
        $this->data['data'] = Planner::where('id', $id)->first();
        $this->data['boards'] = Board::where('is_active', '1')->pluck('name', 'id');
        $this->data['mediums'] = Medium::where('is_active', '1')->pluck('name', 'id');
        $this->data['classes'] = SchoolClass::where('is_active', '1')->pluck('name', 'id');
        $this->data['series'] = BookSeries::where('is_active', '1')->pluck('name', 'id');
        return view('admin.plannerManagement.add', $this->data);
    }
    public function deletePlanner($id)
    {
        $data = Planner::where('id', $id)->first();
        $data->delete();
        return redirect()->route('planner.index')->with(['success' => config('constants.FLASH_REC_DELETE_1')]);

    }


}
