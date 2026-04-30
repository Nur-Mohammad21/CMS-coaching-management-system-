<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{ Exam, ExamQuestion };
use Exception;
use Illuminate\Support\Facades\Log;

class TeacherExamQuestionController extends Controller
{
    public function questionIndex($id)
    { 
        $title = "Exam Questions";
        $exam  = Exam::with(['questions'])->findOrFail($id);
        return view('backend.admin.pages.teacher-exam.questions.index',compact('title','exam'));
    }

    public function createQuestion($id)
    {
        $title = "Exam Questions Create";
        $exam  = Exam::with(['questions'])->findOrFail($id);
        return view('backend.admin.pages.teacher-exam.questions.crate',compact('title','exam'));
    }

    public function storeQuestion(Request $request,$id)
    {  
        try {

            $exam = Exam::with(['questions'])->findOrFail($id);
            $questions = $request->questions;
            $fail = 0;
            $answer_not_set_question = '';
            foreach ($questions as $key => $question){

                // $fail = isset($question['answer']) ? 0 : 1;
                // if ($fail == 1) {
                //     $answer_not_set_question = $question['q'];
                //     break;
                // }

                ExamQuestion::create([
                   'exam_id'            => $exam->id,
                   'question'           => $question['q'],
                   'question_image'     => isset($question['q_image']) ? questionImage($question['q_image']) : null,
                   'answer'             => isset($question['answer']) ? $question['answer'] : null,
                   'options'            => json_encode($question['option']),
                   'explanation'        => $question['explanation'],
                   'explanation_image'  => isset($question['image_explanation']) ? questionImage($question['image_explanation']) : null,
                ]);
            }

            if ($fail == 1) {
                toast('This question ('. $answer_not_set_question .') answer not set yet!', 'error');
                return redirect()->back();
            }

        } catch (Exception $ex) {
            Log::debug("Controller : TeacherExamQuestionController, Method: store");
            Log::debug($ex);
            toast('Exam Create Failed','danger');
            return redirect()->back();
        }

        toast("Question Create Success",'success');
        return redirect()->route('admin.teacher_exam.question-index',$exam->id);
    }

    public function editQuestion($id,$questionId)
    {
        $title = "Edit Question";
        $exam = Exam::findOrFail($id);
        $question = ExamQuestion::findOrFail($questionId);
        $options =  json_decode($question->options);
        $optionItem = [];
        foreach ($options as $option){
            $optionItem[] = $option;
        }
        return view('backend.admin.pages.teacher-exam.questions.edit',compact('title','exam','question','optionItem'));
    }

    public function updateQuestion(Request $request,$id,$questionId)
    {
        $question = ExamQuestion::findOrFail($questionId);
        $question->update([
            'exam_id'           => $id,
            'question'          => $request->input('q'),
            'question_image'    => questionImage($request->q_image,$question->question_image),
            'answer'            => $request->answer,
            'options'           => json_encode($request->option),
            'explanation'       => $request->explanation,
            'explanation_image' => questionImage($request->image_explanation,$question->explanation_image)
        ]);

        toast("Question Update Success",'success');
        return redirect()->route('admin.teacher_exam.question-index',$id);
    }

    public function deleteQuestion($id)
    {
        $question = ExamQuestion::findOrFail($id);
        if (!empty($question->question_image)){
            deleteImage($question->question_image);
        }

        if (!empty($question->explanation_image)){
            deleteImage($question->explanation_image);
        }

        $question->delete();

        toast('Question Delete Success','success');
        return redirect()->back();
    }
}
