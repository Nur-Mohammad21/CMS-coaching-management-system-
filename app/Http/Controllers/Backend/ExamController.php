<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\ChapterExam;
use App\Models\Course;
use App\Models\CourseChapter;
use App\Models\Exam;
use App\Models\ExamQuestion;
use App\Models\StudentExam;
use App\Models\StudentExamQuestion;
use App\Models\StudentFreeExam;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ExamController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       
        $title = "Exam Dashboard";
        $exams = Exam::with(['questions'])->where('status', 'published')->latest()->get();
        return view('backend.admin.pages.exam.exam.index', compact('title', 'exams'));
    }

    public function create()
    {
        $title = "Create Exam";
        return view('backend.admin.pages.exam.exam.create', compact('title'));
    }


    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {


        $randomString = Str::random(20);

        while (Exam::where('unique_id', $randomString)->exists()) {
            // If not unique, generate a new one
            $randomString = Str::random(20);
        }


        $exam = Exam::create([
            'user_id' => Auth::id(),
            'unique_id' => $randomString,
            'name' => $request->input('name'),
            'description' => $request->input('description'),
            'conclusion_text' => $request->input('conclusion_text'),
            'pass_message' => $request->input('pass_message'),
            'fail_message' => $request->input('fail_message'),
            'is_random' => $request->filled('is_random'),
            'incorrect_answer' => $request->filled('incorrect_answer'),
            'correct_incorrect' => $request->filled('correct_incorrect'),
            'display_correct_answer' => $request->filled('display_correct_answer'),
            'display_explanation' => $request->filled('display_explanation'),
            'minutes' => $request->input('minutes'),
            'full_mark' => $request->input('full_mark'),
            'pass_mark' => $request->input('pass_mark'),
        ]);

        toast('Exam Created Successfully', 'success');
        return redirect()->route('admin.exam.exam.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $title = "View Exam";
        $exam =  Exam::with('examQuestions')->findOrFail($id);
        return view('backend.admin.pages.exam.setting.exam_view', compact('title', 'exam'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $title = "Exam Edit";

        $exam = Exam::findOrFail($id);
        return view('backend.admin.pages.exam.exam.edit', compact('title', 'exam'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $exam = Exam::findOrFail($id);
        $exam->update([
            'user_id' => Auth::id(),
            'name' => $request->input('name'),
            'description' => $request->input('description'),
            'conclusion_text' => $request->input('conclusion_text'),
            'pass_message' => $request->input('pass_message'),
            'fail_message' => $request->input('fail_message'),
            'is_random' => $request->filled('is_random'),
            'incorrect_answer' => $request->filled('incorrect_answer'),
            'correct_incorrect' => $request->filled('correct_incorrect'),
            'display_correct_answer' => $request->filled('display_correct_answer'),
            'display_explanation' => $request->filled('display_explanation'),
            'minutes' => $request->input('minutes'),
            'full_mark' => $request->input('full_mark'),
            'pass_mark' => $request->input('pass_mark'),
        ]);

        toast('Exam Setting Update', 'success');
        return redirect()->route('admin.exam.exam.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {


        $exam = Exam::with('questions')->findOrFail($id);
           
        $checkUseLink = $exam->unique_id;

        $exists =ChapterExam::where('exam_link', $checkUseLink)->exists();
        
        if($exists){
            $whereHave =ChapterExam::where('exam_link', $checkUseLink)->first();
            $whichCourse = Course::where('id',$whereHave->course_id)->first();
            $whichChapter = CourseChapter::where('id',$whereHave->course_chapter_id)->first();
            
        toast("Unable to delete. This exam is in use Course Name : <span style='color:red'> $whichCourse->title </span> at chapter : <span style='color:blue'> $whichChapter->name </span>", 'success');
        return redirect()->back();
        }
      
        

        foreach ($exam->questions as $key => $questions) {
            if ($questions->question_image) {
                unlink($questions->question_image);
            }
            if ($questions->explanation_image) {
                unlink($questions->explanation_image);
            }
            if($questions){
                $questions->delete();
            }
        }
        if($exam){
        $exam->delete();
        }
        toast("Exam Delete Success", 'success');
        return redirect()->back();
    }

    public function publishLink($id)
    { 
     
        $exam = Exam::with(['questions'])->findOrFail($id);
        // $exam = ChapterExam::with(['questions'])->findOrFail($id);
        // dd($exam);
        return view('question', compact('exam'));
    }
}
