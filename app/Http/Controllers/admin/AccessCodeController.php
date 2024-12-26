<?php

namespace App\Http\Controllers\admin;

use App\Exports\AccessCodeExport;
use App\Http\Controllers\Controller;
use App\Models\AccessCode;
use App\Models\BookSeries;
use App\Models\Schools;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Maatwebsite\Excel\Facades\Excel;

class AccessCodeController extends Controller
{
    public $data = [];

    public function index(Request $request)
    {
        // Start with a base query
        $this->data['schools'] = Schools::all();
        $this->data['book_series'] = BookSeries::all();
        $query = AccessCode::with('user', 'bookSeries');

        if ($request->filled('access_code')) {
            $query->where('access_code', 'like', '%' . $request->access_code . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('generated_by')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->generated_by . '%');
            });
        }

        if ($request->filled('school_name')) {
            $query->where('school_id', $request->school_name);
        }

        if ($request->filled('book_series_name')) {
            $query->where('book_series_id', $request->book_series_name);
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereDate('start_date', '>=', $request->start_date)
                ->whereDate('end_date', '<=', $request->end_date);
        }

        // Paginate results
        $this->data['accessCode'] = $query->orderBy('created_at', 'DESC')->paginate(config('PAGINATION.default'));

        if ($request->ajax()) {
            $html = view('admin.accessCode.index', $this->data)->render();
            return response()->json(['html' => $html]);
        }

        return view('admin.accessCode.index', $this->data);
    }
    public function accessCodeCreate()
    {
        return view('admin.accessCode.add_edit');
    }

    public function editAccessCode($id)
    {
        $subjects = Subject::where('is_active', 1)->pluck('name', 'id');
        $accessCode = AccessCode::with(['user', 'school', 'board', 'medium', 'usedBy'])->findOrFail($id);
        return view('admin.accessCode.edit', compact('accessCode', 'subjects'));
    }
    // accessCodeSave is update function becuase access code saving trow livewire
    public function accessCodeSave(Request $request)
    {
        // Validate the input data
        $request->validate([
            'access_code' => 'required|string|max:255',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after:start_date',
        ]);
        // Find the AccessCode by ID
        $accessCode = AccessCode::findOrFail($request->id);
        // Update the AccessCode with new data
        $subjectIds = implode(',', $request->subject_id);

        $accessCode->update([
            'access_code' => $request->access_code,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'subject_id' => $subjectIds,
        ]);

        // Redirect back with success message
        return redirect()->route('access.code.index')->with('success', config('constants.FLASH_REC_UPDATE_1'));
    }
    public function destroy($id)
    {

        // Find the accessCode by ID
        $accessCode = AccessCode::findOrFail($id);
        if ($accessCode) {
            // Check if there are user using for this accessCode
            if ($accessCode->user_id) {
                // Soft delete the accessCode
                return redirect()->back()->with(['error' => config('constants.FLASH_REC_DELETE_0')]);
            } else {
                // Force delete the accessCode since no subscriptions exist
                $accessCode->forceDelete();
                return redirect()->back()->with(['success' => config('constants.FLASH_REC_DELETE_1')]);
            }
        }
        return redirect()->back()->with(['error' => config('constants.FLASH_REC_DELETE_0')]);
    }
    public function schoolAccessCode()
    {
        return view('admin.accessCode.school-code-access', $this->data);
    }
    public function accessCodeActivate($id)
    {
        $accessCode = AccessCode::find($id);
        $accessCode->is_active === 1 ? $accessCode->is_active = 0 : $accessCode->is_active = 1;
        $accessCode->save();

        return redirect()->back()->with(['success' => config('constants.FLASH_STATUS')]);
    }

    public function exportPrint($classId)
    {
        // Fetch data for the given classId
        $accessCodes = AccessCode::with(['board', 'class', 'medium', 'usedBy', 'school'])
            ->where('class_id', $classId)
            ->get();

        // Return print-friendly view
        return view('admin.accessCode.print_access_code', ['accessCodes' => $accessCodes]);
    }
    public function exportCode(Request $request, $type)
    {
        $query = AccessCode::with(['board', 'class', 'medium', 'user', 'school','bookSeries']);

        if ($request->filled('access_code')) {
            $query->where('access_code', 'like', '%' . $request->access_code . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('generated_by')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->generated_by . '%');
            });
        }

        if ($request->filled('school_name')) {
            $query->where('school_id', $request->school_name);
        }

        if ($request->filled('book_series_name')) {
            $query->where('book_series_id', $request->book_series_name);
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereDate('start_date', '>=', $request->start_date)
                ->whereDate('end_date', '<=', $request->end_date);
        }

        $accessCodes = $query->get();

        if ($type === 'csv') {
            $file = Excel::raw(new AccessCodeExport($accessCodes), \Maatwebsite\Excel\Excel::CSV);
            // Return the file with custom headers using Response::download()
            return Response::make($file, 200, [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="access_codes.csv"',
            ]);
        } elseif ($type === 'excel') {
            $file = Excel::raw(new AccessCodeExport($accessCodes), \Maatwebsite\Excel\Excel::XLSX);

            return Response::make($file, 200, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'Content-Disposition' => 'attachment; filename="access_codes.xlsx"',
            ]);
        } elseif ($type === 'print') {
            return view('admin.accessCode.print_access_code', compact('accessCodes'));
        }

        return redirect()->back()->with('error', 'Invalid export type');
    }
    public function sendCode(Request $request, $type)
    {
        $query = AccessCode::with(['board', 'class', 'medium', 'user', 'school','bookSeries']);

        if ($request->filled('access_code')) {
            $query->where('access_code', 'like', '%' . $request->access_code . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('generated_by')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->generated_by . '%');
            });
        }

        if ($request->filled('school_name')) {
            $query->where('school_id', $request->school_name);
        }

        if ($request->filled('book_series_name')) {
            $query->where('book_series_id', $request->book_series_name);
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereDate('start_date', '>=', $request->start_date)
                ->whereDate('end_date', '<=', $request->end_date);
        }

        $accessCodes = $query->get();

        if ($type === 'mail') {
            $this->sendMail($request->email);
            //    dd('here');
        } else {
            $this->sendSms($request->mobile_number);
        }
    }
    private function sendMail($email)
    {
        return 'SMTP Required';

        try {
            return 'SMTP Required';
        } catch (\Exception $e) {
            return redirect()->back()->with(['error' => config('constants.FLASH_TRY_CATCH')]);
        }
    }

    private function sendSms($mobileNo)
    {
        try {
            return 'SMS Api Required';
        } catch (\Exception $e) {
            return redirect()->back()->with(['error' => config('constants.FLASH_TRY_CATCH')]);
        }
    }
}
