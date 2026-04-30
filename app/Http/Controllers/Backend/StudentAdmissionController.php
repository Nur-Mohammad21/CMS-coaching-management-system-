<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Admission;
use Illuminate\Http\Request;

class StudentAdmissionController extends Controller
{
    //get all admission
    public function getStudentAdmission()
{
    $admissions = Admission::paginate(10); // paginated students

    // Attach latest due_amount from transactions
    foreach ($admissions as $admission) {
        $latestTransaction = \App\Models\Transaction::where('student_id', $admission->id)
            ->latest()
            ->first();

        $admission->due_amount = $latestTransaction ? $latestTransaction->due_amount : 0;
    }
    // dd($admissions);

    return view('backend.admin.pages.admission.admission', compact('admissions'));
}



    public function approve($id)
{
    $admission = Admission::findOrFail($id);
    
    // You can update a column like:
    // $admission->status = 'approved';
    // $admission->save();

    return redirect()->back()->with('success', 'Admission approved successfully.');
}
}
