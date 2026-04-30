<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Admission;
use App\Models\Transaction;

class AdmissionController extends Controller
{
    //show admission page
    public function show()
    {
        
        $courses = Course::where('is_delete', 0)->get();
        return view('frontend.admission.admission', compact('courses'));
    }
    public function showBack()
    {
        $courses = Course::where('is_delete', 0)->get();
        return view('frontend.admission.admission_back', compact('courses'));
    }


    //store admission
    public function store(Request $request)
    {
        $validated = $request->validate([
            'branchName' => 'required|string|max:255',
            'fullNameInEnglish' => 'required|string|max:255',
            'fullNameInBangla' => 'required|string|max:255',
            'dob' => 'required|date',
            'fatherName' => 'required|string|max:255',
            'motherName' => 'required|string|max:255',
            'presentAddress' => 'nullable|string',
            'permanentAddress' => 'nullable|string',
            'contactNumHome' => 'nullable|string|max:20',
            'contactNumCell' => 'nullable|string|max:20',
            'course_name' => 'required|string',
            'institution' => 'nullable|string|max:255',
            'board' => 'nullable|string|max:255',
            'group' => 'nullable|string|max:255',
            'gpaWithoutFourSub' => 'nullable|string|max:5',
            'gpaWithFourSub' => 'nullable|string|max:5',
            'referance' => 'nullable|string|max:255',
            'student_signature' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'gurdian_signature' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'authority_signature' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'total_course_fee' => 'required|numeric',
            
        ]);
        $signaturePaths = [];

        foreach (['student_signature', 'gurdian_signature', 'authority_signature'] as $field) {
            if ($request->hasFile($field)) {
                $image = $request->file($field);
                $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('signature'), $filename);
                $signaturePaths[$field] = 'signature/' . $filename;
            }
        }
        $validated = array_merge($validated, $signaturePaths);


        $validatedPayment = $request->validate([
            'payment_mobile' => 'nullable|string|max:20',
            'payment_amount' => 'nullable|numeric',
            'transaction_id' => 'nullable|string|max:255',
            
        ]);
        
        $admission = Admission::create($validated);

        $due = $validated['total_course_fee'] - $validatedPayment['payment_amount'];

    // Create Transaction record
    Transaction::create([
        'student_id' => $admission->id,
        'payment_mobile' => $validatedPayment['payment_mobile'],
        'payment_amount' => $validatedPayment['payment_amount'],
        'transaction_id' => $validatedPayment['transaction_id'],
        'due_amount' => $due,
    ]);

        return redirect()->back()->with('success', 'Admission form submitted successfully.');
    }


    public function approve($id)
    {
        $admission = Admission::findOrFail($id);
        $admission->is_approve = 1;
        $admission->save();

        return back()->with('success', 'Admission approved successfully.');
    }

    // Reject Admission
    public function reject($id)
    {
        $admission = Admission::findOrFail($id);
        $admission->is_approve = 0;
        $admission->save();

        return back()->with('warning', 'Admission rejected.');
    }

    // View Payment Transaction
    public function viewTransaction($id)
    {
        $student = Admission::findOrFail($id);
        $transactions = Transaction::where('student_id', $id)->get();

        return view('frontend.admission.transaction_view', compact('student', 'transactions'));
    }

    // Add Payment Form Page (You can build form in a blade)
    public function addPayment($id)
{
    $student = Admission::findOrFail($id);
    $transaction = Transaction::where('student_id', $id)->latest()->first();
    // dd($transaction);
    return view('frontend.admission.add_payment', compact('student', 'transaction'));
}


    // Delete Admission
    public function destroy($id)
    {
        $admission = Admission::findOrFail($id);
        $admission->delete();

        return redirect()->back()->with('error', 'Admission deleted successfully.');
    }

    public function storePayment(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:admissions,id',
            'payment_mobile' => 'required',
            'payment_amount' => 'required',
            'transaction_id' => 'required',
            'due_amount' => 'required',
        ]);

        $student = Admission::findOrFail(id: $request->student_id);
        
        Transaction::create([
            'student_id' => $student->id,
            'payment_mobile' => $request->payment_mobile,
            'payment_amount' => $request->payment_amount,
            'transaction_id' => $request->transaction_id,
            'due_amount' => $request->due_amount - $request->payment_amount,
        ]);

        return redirect()->route('get.all.addmission')->with('success', 'Payment recorded successfully.');
    }

    public function printInvoice($id)
{
    $transaction = Transaction::findOrFail($id);
    $student = $transaction->student; // Make sure this relation exists

    return view('frontend.admission..invoice', compact('transaction', 'student'));
}


}
