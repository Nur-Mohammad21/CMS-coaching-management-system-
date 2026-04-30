<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CoursePdf;
use App\Models\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PdfController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = "Pdf Dashboard";
        $pdfs = CoursePdf::latest()->get();
        return view('backend.admin.pages.pdf.index', compact('title', 'pdfs'));
    }

    public function lectureNotes($type)
    {     
        $course = Course::findOrFail(courseId());
        if ($type == 'lecture-notes') { 
            $title = 'PDF Lecture Notes';
            $lecture_notes =  Pdf::where('type', 'lecture-notes')->where('course_id', courseId())->get();
            return view('backend.admin.pages.course.pdf.lecture_notes', compact('lecture_notes', 'type','course','title'));
        } elseif ($type == 'cq-questions') {
            $title = 'PDF CQ Questions';
            $cq_questions =  Pdf::where('type', 'cq-questions')->where('course_id', courseId())->get();
            return view('backend.admin.pages.course.pdf.cq_questions', compact('cq_questions', 'type','course','title'));
        } elseif ($type == 'cq-questions-solve') {
            $title = 'PDF CQ Questions Solve';
            $cq_questions_solves =  Pdf::where('type', 'cq-questions-solve')->where('course_id', courseId())->get();
            return view('backend.admin.pages.course.pdf.cq_questions_solve', compact('cq_questions_solves', 'type','course','title'));
        } elseif ($type == 'pdf-questions') {
            $title = 'PDF Questions';
            $pdf_questions =  Pdf::where('type', 'pdf-questions')->where('course_id', courseId())->get();
            return view('backend.admin.pages.course.pdf.pdf_questions', compact('pdf_questions', 'type','course','title'));
        } elseif ($type == 'pdf-questions-solve') {
            $title = 'PDF Questions Solve';
            $pdf_questions_solves =  Pdf::where('type', 'pdf-questions-solve')->where('course_id', courseId())->get();
            return view('backend.admin.pages.course.pdf.pdf_questions_solve', compact('pdf_questions_solves', 'type','course','title'));
        } elseif ($type == 'omr-form-essentials') {
            $title = 'Essentials';
            $omr_form_essentials =  Pdf::where('type', 'omr-form-essentials')->where('course_id', courseId())->get();
            return view('backend.admin.pages.course.pdf.omr_form_essentials', compact('omr_form_essentials', 'type','course','title'));
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = "Create Pdf";
        return view('backend.admin.pages.pdf.create', compact('title'));
    }

    public function pdfCreate($type)
    {
        return view('backend.admin.pages.course.pdf.create_pdf', compact('type'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    public function pdfStore(Request $request)
    {
        //return $request;
        // dd($request->all());

        // foreach ($request->serial as $key => $value) {
        //     Pdf::create([
        //         'user_id' => Auth::id() ? Auth::id() : null,
        //         'course_id' => courseId() ? courseId() : null,
        //         'type' => $request->type ? $request->type : null,
        //         'title' => $request->title[$key] ? $request->title[$key] : null,
        //         'serial' => $request->serial[$key] ? $request->serial[$key] : null,
        //         'pdf' => $request->pdf[$key] ? $request->pdf[$key] : null,
        //         'published_link' => $request->link[$key] ? $request->link[$key] : null,
        //     ]);
        // }

        foreach ($request->serial as $key => $value) {
            Pdf::create([
                'user_id' => Auth::id() ?? null,
                'course_id' => courseId() ?? null,
                'type' => $request->type ?? null,
                'title' => $request->title[$key] ?? null,
                'serial' => $request->serial[$key] ?? null,
                'pdf' => $request->pdf[$key] ?? null,
                'published_link' => $request->link[$key] ?? null,
            ]);
        }
        
        toast('Pdf added success', 'success');
        return redirect()->back();
        // return redirect()->route('admin.pdf.index', ['type' => $request->type]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $pdf = Pdf::findOrFail($id);
        return view('backend.admin.pages.course.pdf.show', compact('pdf'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {    
     
        $title = "Edit Pdf";
        $pdf = CoursePdf::findOrFail($id);
       
        return view('backend.admin.pages.pdf.edit', compact('pdf','title'));
    }


    public function editPdf(string $id)
    { 
        $title = "Edit Pdf";
        $pdf = Pdf::findOrFail($id);
        return view('backend.admin.pages.pdf.editpdf', compact('pdf','title'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $pdf =  Pdf::findOrFail($id);

    
        if ($request->pdf) {
            $path = $request->file('pdf')->store('/pdfs', ['disk' => 'my_files']);
        } else {
            $path = $pdf->pdf;
        }
        $pdf->update([
            'user_id' => Auth::id(),
            'course_id' => courseId(),
            'type' => $request->type,
            'title' => $request->title,
            'serial' => $request->serial,
            'pdf' => $path,
        ]);
        toast('Data Updated', 'success');
        return redirect()->route('admin.pdf.index');
    }


    public function pdfUpdate(Request $request){
             
        // dd($request->serial);
        //   dd($request->all());
        $pdf = Pdf::where('id',$request->pdf_id)->first();
        $pdf->serial = $request->serial;
        $pdf->title = $request->title;
        $pdf->published_link = $request->published_link;
        if(isset($request->pdf)){
            $pdf->pdf = $request->pdf;
        }
        $pdf->save();
       return redirect()->back();
    }


    public function updatePdf(Request $request){
          
        // dd($request->all());

        $pdf = CoursePdf::where('id',$request->pdf_id)->first();
        $pdf->name = $request->name;
        if($request->pdf){
            @unlink($pdf->pdf);
            $pdf->pdf =  uploadPdf($request->pdf);
        }
        $pdf->save();
        toast('Pdf Update', 'success');
        // return redirect()->route('admin.pdf.index');
        return redirect()->back();
    }

    public function mainPdfDelete($id){

        $coursePdf = CoursePdf::where('id',$id)->first();

        while (Pdf::where('published_link', $coursePdf->published_link)->exists()) {
            $checkPdf =  Pdf::where('published_link', $coursePdf->published_link)->first();
            $Course = Course::where('id',$checkPdf->course_id)->first();
            // If not unique, generate a new one
            toast("Pdf can not be deleted because this pdf is being used in <span class='text-danger'> $Course->title </span> <span>course</span>", "danger");
            return redirect()->back();
        }

        $coursePdf->delete();
        toast('Pdf Delete', 'success');
        return redirect()->back();
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {       
        
        $pdf = Pdf::findOrFail($id);
        $pdf->delete();
        toast('Pdf Deleted', 'success');
        return redirect()->back();
    }

    public function savePdf(Request $request)
    {
        $randomString = Str::random(30);
        while (CoursePdf::where('published_link', $randomString)->exists()) {
            // If not unique, generate a new one
            $randomString = Str::random(30);
        }
        CoursePdf::create([
            'name' => $request->name,
            'published_link' => $randomString,
            'pdf' => uploadPdf($request->pdf)
        ]);
        toast('Pdf Saved', 'success');
        return redirect()->route('admin.pdf.index');
    }

    public function pdfLinkEditCheck(Request $request){

        $checkExam = CoursePdf::where('published_link',$request->selectLinks)->first();
        $formData = '<input type="text" name="title[]" value="'.$checkExam->name.'" id="title" min="" max="" class="form-control examLink " placeholder="Chapter Exam Title"> <input type="hidden" name="pdf[]" value="'.$checkExam->pdf.'" id="title" min="" max="" class="form-control examLink"> ';
        return response()->json($formData);
    }


    public function pdfLinkEditCheckEdit(Request $request){

        $checkExam = CoursePdf::where('published_link',$request->selectLinks)->first();
        $formData = '<input type="text" name="title" value="'.$checkExam->name.'" id="title" min="" max="" class="form-control examLink " placeholder="Chapter Exam Title"> <input type="hidden" name="pdf" value="'.$checkExam->pdf.'" id="title" min="" max="" class="form-control examLink"> ';
        return response()->json($formData);
    }


    public function pdfLinkCheckLoop(Request $request){

        $checkExam = CoursePdf::where('published_link',$request->selectLinks)->first();
        $formData = '<input type="text" name="title[]" value="'.$checkExam->name.'" id="title" min="" max="" class="form-control examLink " placeholder="Chapter Exam Title"> <input type="hidden" name="pdf[]" value="'.$checkExam->pdf.'" id="title" min="" max="" class="form-control examLink"> ';
        return response()->json($formData);
    }
}
