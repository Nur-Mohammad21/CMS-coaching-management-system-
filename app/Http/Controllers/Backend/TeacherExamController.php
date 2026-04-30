<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Log};
use Illuminate\Support\Str;
use Exception;

class TeacherExamController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $authUser = Auth::user();
        $title = "Start Making Your Full Questions";
        if ($authUser->type == 'super_admin') {
            $exams = Exam::with(['questions'])->where('status', 'unpublished')->latest()->get();
        } else {
            $exams = Exam::with(['questions'])->where(['status' => 'unpublished', 'user_id' => Auth::id()])->latest()->get();
        }

        return view('backend.admin.pages.teacher-exam.exam.index', compact('title', 'exams'));
    }

    public function create()
    {
        $title = "Create Exam";
        return view('backend.admin.pages.teacher-exam.exam.create', compact('title'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {   
        // validation code is here
        try {

            Exam::create([
                'user_id'           => Auth::id(),
                'unique_id'         => Str::random(20),
                'name'              => $request->input('name'),
                'description'       => $request->input('description'),
                'conclusion_text'   => $request->input('conclusion_text'),
                'pass_message'      => $request->input('pass_message'),
                'fail_message'      => $request->input('fail_message'),
                'is_random'         => $request->filled('is_random'),
                'incorrect_answer'  => $request->filled('incorrect_answer'),
                'correct_incorrect' => $request->filled('correct_incorrect'),
                'display_correct_answer' => $request->filled('display_correct_answer'),
                'display_explanation' => $request->filled('display_explanation'),
                'minutes'           => $request->input('minutes'),
                'full_mark'         => $request->input('full_mark'),
                'pass_mark'         => $request->input('pass_mark'),
                'status'            => 'unpublished',
            ]);
        } catch (Exception $ex) {
            Log::debug("Controller : TeacherExamController, Method: store");
            Log::debug($ex);
            toast('Exam Create Failed', 'danger');
            return redirect()->route('admin.teacher_exam.teacher-exam.index');
        }

        toast('Exam Created Successfully', 'success');
        return redirect()->route('admin.teacher_exam.teacher-exam.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $title = "View Exam";
        $exam  =  Exam::with('examQuestions')->findOrFail($id);
        return view('backend.admin.pages.teacher-exam.setting.exam_view', compact('title', 'exam'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $title = "Exam Edit";
        $exam  = Exam::findOrFail($id);
        return view('backend.admin.pages.teacher-exam.exam.edit', compact('title', 'exam'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $exam = Exam::findOrFail($id);
        if (!$exam) {
            toast('Sorry, this exam not found', 'error');
            return redirect()->back();
        }

        // validation code is here

        try {

            $exam->update([
                'user_id'           => Auth::id(),
                'name'              => $request->input('name'),
                'description'       => $request->input('description'),
                'conclusion_text'   => $request->input('conclusion_text'),
                'pass_message'      => $request->input('pass_message'),
                'fail_message'      => $request->input('fail_message'),
                'is_random'         => $request->filled('is_random'),
                'incorrect_answer'  => $request->filled('incorrect_answer'),
                'correct_incorrect' => $request->filled('correct_incorrect'),
                'display_correct_answer' => $request->filled('display_correct_answer'),
                'display_explanation' => $request->filled('display_explanation'),
                'minutes'           => $request->input('minutes'),
                'full_mark'         => $request->input('full_mark'),
                'pass_mark'         => $request->input('pass_mark'),
                'status'            => 'unpublished',
            ]);
        } catch (Exception $ex) {
            Log::debug("Controller : TeacherExamController, Method: update");
            Log::debug($ex);
            toast('Exam Update Failed', 'danger');
            return redirect()->route('admin.teacher_exam.teacher-exam.index');
        }

        toast('Exam Updated Successfully', 'success');
        return redirect()->route('admin.teacher_exam.teacher-exam.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $exam = Exam::with('questions')->findOrFail($id);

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
        return view('question', compact('exam'));
    }

    public function publish($id)
    {
        $exam = Exam::find($id);
        if (!$exam) {
            toast('Sorry, this exam not found', 'error');
            return redirect()->back();
        }

        $exam->status = 'published';
        $exam->update();

        toast("Exam Published Success", 'success');
        return redirect()->back();
    }
}
