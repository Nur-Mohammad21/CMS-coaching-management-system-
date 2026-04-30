<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Mail\EnroleMail;
use App\Mail\InvoiceMail;
use App\Models\Course;
use App\Models\Enrole;
use App\Models\FBGroupAccessCode;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class EnrolmentController extends Controller
{
    public function enrole()
    {
        //return  $enrols = Enrole::where('status','pending')->get();

        $enrols = Enrole::orderBy('id','DESC')->with(['user', 'payment', 'course'])->whereNull('is_delete')->where('status', 'pending')->get();
        // dd($enrols);
        return view('backend.admin.pages.enrole.index', compact('enrols'));
    }

    public function recycleBin()
    {
        //return  $enrols = Enrole::where('status','pending')->get();

        $enrols = Enrole::with(['user', 'payment', 'course'])->where('status', 'pending')->where('is_delete', 1)->get();
        return view('backend.admin.pages.enrole.recyclebin', compact('enrols'));
    }

    public function enroleApprove($id)
    {
        $enrole = Enrole::findOrFail($id);
        $course = Course::with(['courseDetails'])->findOrFail($enrole->course_id);
        $payment = Payment::findOrFail($enrole->payment_id);
        $user = User::findOrFail($enrole->user_id);
        $code = FBGroupAccessCode::where('enrole_id', $enrole->id)->where('user_id', $user->id)->first();
        $invoice  = Enrole::with(['payment','course','course.courseDetails'])->findOrFail($id);

        if( $user->selected_course_id == null){
            $updateUser= User::where('id',$enrole->user_id)->first();
            $updateUser->selected_course_id =  $course->id;
            $updateUser->save();
        }

        $data = [
            'enrole' => $enrole,
            'course' => $course,
            'payment' => $payment,
            'user' => $user,
            'code' => $code,
            'invoice'=>$invoice,
            'logo' => public_path('frontend/images/ensiner_logo.png')
        ];

      
        Mail::to($user->email)->send(new EnroleMail($data));

        $enrole->update([
            'status' => 'approve'
        ]);

        $payment->update([
            'status' => 'approve',
        ]);

        $user->update([
            'is_approve' => true,
        ]);

        $code->update([
            'status' => 'published',
        ]);

        toast('Course Approve Success... :)', 'success');
        return redirect()->route('admin.enrole.approve');
    }

    public function enroleDecline($id)
    {
        $enrole = Enrole::findOrFail($id);

        $enrole->is_delete = 1;
        $enrole->save();


        // $fbGroupAccessCodes = FBGroupAccessCode::where('enrole_id', $enrole->id)->where('user_id', $enrole->user_id)->first();
        // $payment = Payment::findOrFail($enrole->payment_id);


        // $checkUserEnrole = Enrole::where('user_id', $enrole->user_id)->get();

        // // dd($checkUserEnrole->count());
        // $fbGroupAccessCodes->delete();

        // if ($checkUserEnrole->count() == 1) {
        //     User::where('id', $enrole->user_id)->delete();
        // }

        // $enrole->delete();

        // $payment->delete();
        // // $enrole->update([
        // //     'status' => 'decline'
        // // ]);

        // // $payment->update([
        // //     'status' => 'decline',
        // // ]);

        toast('Student Enrollment Request deleted to Recyle Bin. :(', 'success');
        return redirect()->route('admin.enrole.approve');
    }

    public function recycleBinRestore($id)
    {
        $enrole = Enrole::findOrFail($id);

        $enrole->is_delete = null;
        $enrole->save();


        // $fbGroupAccessCodes = FBGroupAccessCode::where('enrole_id', $enrole->id)->where('user_id', $enrole->user_id)->first();
        // $payment = Payment::findOrFail($enrole->payment_id);


        // $checkUserEnrole = Enrole::where('user_id', $enrole->user_id)->get();

        // // dd($checkUserEnrole->count());
        // $fbGroupAccessCodes->delete();

        // if ($checkUserEnrole->count() == 1) {
        //     User::where('id', $enrole->user_id)->delete();
        // }

        // $enrole->delete();

        // $payment->delete();
        // // $enrole->update([
        // //     'status' => 'decline'
        // // ]);

        // // $payment->update([
        // //     'status' => 'decline',
        // // ]);

        toast('Enrollment Request has been Restored.', 'success');
        return redirect()->back();
    }


    public function recycleBinDelete($id)
    {
        $enrole = Enrole::findOrFail($id);

        $fbGroupAccessCodes = FBGroupAccessCode::where('enrole_id', $enrole->id)->where('user_id', $enrole->user_id)->first();
        $payment = Payment::findOrFail($enrole->payment_id);

        $checkUserEnrole = Enrole::where('user_id', $enrole->user_id)->get();

        // dd($checkUserEnrole->count());
        $fbGroupAccessCodes->delete();

        if ($checkUserEnrole->count() == 1) {
            User::where('id', $enrole->user_id)->delete();
        }

        $enrole->delete();

        $payment->delete();
        // $enrole->update([
        //     'status' => 'decline'
        // ]);

        // $payment->update([
        //     'status' => 'decline',
        // ]);

        toast('Recycle Bin Restored... :(', 'success');
        return redirect()->back();
    }

    public function enroleDelete(Request $request)
    {

        $enroles = Enrole::whereIn('id', $request->selected_messages)->get();
      
        // Loop through each enrole and delete related records
        foreach ($enroles as $enrole) {
            // Find the related FBGroupAccessCode records and delete them
            FBGroupAccessCode::where('enrole_id', $enrole->id)
                ->where('user_id', $enrole->user_id)
                ->delete();

            // Check if the user has only one enrole
            $checkUserEnrole = Enrole::where('user_id', $enrole->user_id)->count();
            if ($checkUserEnrole == 1) {
                // Delete the user if they only have one enrole
                User::where('id', $enrole->user_id)->delete();
            }

            // Delete the payment record
            Payment::where('id', $enrole->payment_id)->delete();

            // Delete the enrole itself
            $enrole->delete();
        }
        toast('Recycle Bin Dleted... :(', 'success');
        return redirect()->back();
    }
}
