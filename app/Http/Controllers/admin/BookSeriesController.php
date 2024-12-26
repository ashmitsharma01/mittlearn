<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Board;
use App\Models\BookSeries;
use App\Models\Medium;
use Illuminate\Http\Request;
class BookSeriesController extends Controller
{
    public $data = [];
    public function bookSeriesShow()
    {
        // $data = BookSeries::paginate(10);
        $data = BookSeries::with(['board', 'medium'])->orderBy('id', 'DESC')->paginate(config('PAGINATION.default'));
        return view('admin.bookSeries.index', ['data' => $data]);
    }

    public function editBookSeries($id)
    {
        $data = BookSeries::with(['board', 'medium'])->where('id', $id)->first();
        $boards = Board::where('is_active','1')->pluck('name', 'id');
        $mediums = Medium::where('is_active','1')->pluck('name', 'id');
        return view('admin.bookSeries.add', ['data' => $data,'boards' => $boards, 'mediums' => $mediums]);
    }
    public function createBookSeries()
    {
        $this->data['boards'] = Board::where('is_active','1')->pluck('name', 'id');
        $this->data['mediums'] = Medium::where('is_active','1')->pluck('name', 'id');
        return view('admin.bookSeries.add',$this->data);
    }

    public function bookSeriesSave(Request $request)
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
        $slug = generateUniqueSlug($request->name, BookSeries::class, 'slug', $request->id);

        $res = BookSeries::updateOrCreate(['id' => $request->id],   ['name' => $request->name, 'is_active' => $request->is_active, 'board_id' => $request->board_id, 'medium_id' => $request->medium_id , 'short_code' => $request->short_code, 'slug' => $slug] );
        if ($res) {
            return redirect()->route('book.series.index')->with(['success' => $success]);
        }
        return redirect()->back()->with(['error' => $error]);
    }


    public function bookSeriesDelete($id)
    {
        $data = BookSeries::where('id', $id)->first();
        $data->delete();
        return redirect()->route('book.series.index')->with(['success' => config('constants.FLASH_REC_DELETE_1')]);
   
    }

}
