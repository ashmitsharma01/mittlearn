<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\ContactInquiry;
use App\Models\SchoolClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnquiriesController extends Controller
{
    public $data = [];
    public function allEnquiries(Request $request,)
    {
        $this->data['enquiry'] = ContactInquiry::paginate(config('PAGINATION.default'));
        return view('admin.enquiries.index', $this->data);
    }
    public function enquiryView($id)
    {
        $this->data['data'] = ContactInquiry::where('id', $id)->update(['read_at' => now()]);
        $this->data['data'] = ContactInquiry::where('id', $id)->first();

        return view('admin.enquiries.view', $this->data);
    }
    public function enquirySave(Request $request, $id)
    {
        $res = ContactInquiry::where('id', $id)->update(['reply_subject' => $request->reply_subject, 'response_message' => $request->reply_message, 'resolved_by' =>  Auth::id(), 'resolved_at' =>  now()]);
        $subject = $request->reply_subject;
        $description = $request->reply_message;
        $recipient = $request->email;
        // Mail::to($recipient)->send(new TriggerEmail($subject, $description));
        if ($res) {
            return redirect()->back()->with(['success' => "Mail sent successfully"]);
        }
        return redirect()->back()->with(['error' => config('constants.FLASH_REC_ADD_0')]);
    }
}
