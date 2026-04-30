<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\ExamQuestion;
use Illuminate\Http\Request;

class ExamQuestionController extends Controller
{
    public function questionIndex($id)
    {   
        $title = "Exam Questions";
        $exam = Exam::with(['questions'])->findOrFail($id);
        return view('backend.admin.pages.exam.questions.index', compact('title', 'exam'));
    }

    public function createQuestion($id)
    {
        $title = "Exam Questions Create";
        $exam = Exam::with(['questions'])->findOrFail($id);
        return view('backend.admin.pages.exam.questions.crate', compact('title', 'exam'));
    }

    public function storeQuestion(Request $request, $id)
    {
        $exam = Exam::with(['questions'])->findOrFail($id);
        $questions = $request->questions;
        foreach ($questions as $key => $question) {
            ExamQuestion::create([
                'exam_id' => $exam->id,
                'question' => $question['q'],
                'question_image' => isset($question['q_image']) ? questionImage($question['q_image']) : null,
                'answer' => isset($question['answer']) ? $question['answer'] : null,
                'options' => json_encode($question['option']),
                'explanation' => $question['explanation'],
                'explanation_image' => isset($question['image_explanation']) ? questionImage($question['image_explanation']) : null,
            ]);
        }

        toast("Question Create Success", 'success');
        return redirect()->route('admin.exam.question-index', $exam->id);
    }

    public function editQuestion($id, $questionId)
    {
        $title = "Edit Question";
        $exam = Exam::findOrFail($id);
        $question = ExamQuestion::findOrFail($questionId);
        $options =  json_decode($question->options);
        $optionItem = [];
        foreach ($options as $option) {
            $optionItem[] = $option;
        }
        return view('backend.admin.pages.exam.questions.edit', compact('title', 'exam', 'question', 'optionItem'));
    }

    public function updateQuestion(Request $request, $id, $questionId)
    {
        $question = ExamQuestion::findOrFail($questionId);
        $question->update([
            'exam_id' => $id,
            'question' => $request->input('q'),
            'question_image' => questionImage($request->q_image, $question->question_image),
            'answer' => $request->answer,
            'options' => json_encode($request->option),
            'explanation' => $request->explanation,
            'explanation_image' => questionImage($request->image_explanation, $question->explanation_image)
        ]);

        toast("Question Update Success", 'success');
        return redirect()->route('admin.exam.question-index', $id);
    }

    public function deleteQuestion($id)
    {
        $question = ExamQuestion::findOrFail($id);
        if (!empty($question->question_image)) {
            deleteImage($question->question_image);
        }

        if (!empty($question->explanation_image)) {
            deleteImage($question->explanation_image);
        }

        $question->delete();

        toast('Question Delete Success', 'success');
        return redirect()->back();
    }

    public function updateQuestionFinal(Request $request)
    {

        // Assuming $request->all() contains the array you posted
        $data = $request->except('_token','_method','exam_id');
          
        // dd($data);
        // Assuming you have an array of IDs and their corresponding std_given_answer values
       

        // Update the records
        foreach ($data as $key => $stdGivenAnswer) {

        //  $quesation =    ExamQuestion::where('id', $key)->update(['answer' => $stdGivenAnswer]);
            
        //  dd($stdGivenAnswer);
            $question = ExamQuestion::where('id',$key)->first();
            $question->answer = $stdGivenAnswer['std_given_answer'];
            $question->save();
            // dd($question);
        }
           return redirect()->back();

        
    }
}
