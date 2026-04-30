<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Mail\AdminSendMailToStudent;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = "All Contact Message";
        $messages = Contact::where('phone', 'LIKE', '01%')
        ->orWhere('phone', 'LIKE', '+88%')
        ->orWhere('phone', 'LIKE', '088%')
        ->orWhere('phone', 'LIKE', '0088%')
        ->latest()
        ->get();
        return view('backend.admin.pages.contact.index', compact('title', 'messages'));
    }


    public function spanStudentMessage()
    {
        $title = "All Span Message";
        $messages = Contact::where('phone', 'NOT LIKE', '01%')
        ->where('phone', 'NOT LIKE', '+88%')
        ->where('phone', 'NOT LIKE', '088%')
        ->where('phone', 'NOT LIKE', '0088%')
        ->latest()
        ->get();
        return view('backend.admin.pages.contact.indexsp', compact('title', 'messages'));
    }


    public function deleteSpanStudentMessage(){

        try {
            // Delete all records matching the phone conditions
            Contact::where('phone', 'NOT LIKE', '01%')
                ->where('phone', 'NOT LIKE', '+88%')
                ->where('phone', 'NOT LIKE', '088%')
                ->where('phone', 'NOT LIKE', '0088%')
                ->delete();
                toast('All Span Message Delete');
            return redirect()->back();
        } catch (\Exception $e) {
            toast('Something Went Wrong ');

            return redirect()->back();
        }
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        if (invalidPermission('Contact.Delete')) {
            return redirect()->back();
        }
        Contact::findOrFail($id)->delete();
        toast('Message Delete Success');
        return back();
    }

    public function sendMail(Request $request)
    {



        $messages = Contact::where('id', $request->messageId)->first();

        if ($request->hasFile('image')) {

            $sendMail = [
                'name' => $messages->first_name,
                'body' => $request->reply_content,
                'topic' => $messages->topic,
                'image' => $request->file('image')  // Pass the image file object
            ];
        } else {
            $sendMail = [
                'name' => $messages->first_name,
                'body' => $request->reply_content,
                'topic' => $messages->topic
            ];
        }

        Mail::to($messages->email)->send(new AdminSendMailToStudent($sendMail));

        toast('Mail has been Sent successfully', 'success');
        return redirect()->back();
    }




    public function bulkDelete(Request $request)
    {
       
        
        $selectedMessages = $request->input('selected_messages');

        if (!empty($selectedMessages)) {
            Contact::whereIn('id', $selectedMessages)->delete();

            toast('Selected messages deleted successfully.', 'success');
            return redirect()->back();
        }
        toast('Message Deleted successfully', 'success');
        return redirect()->back()->with('error', 'No messages selected.');
    }
}
