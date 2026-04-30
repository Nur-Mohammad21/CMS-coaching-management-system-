<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\ChapterExam;
use App\Models\CourseChapter;
use App\Models\Exam;
use App\Models\ExamQuestion;
use App\Models\StudentExam;
use App\Models\StudentExamQuestion;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ExamController extends Controller
{
    /**
     * Display a listing of the resource.
     * @param null $unique_id
     */
    public function index()
    {

        $title = "Exam Of All chapters";

        $chapters = CourseChapter::with(['chapterExams' => function ($query) {
            $query->orderBy('serial', 'ASC');
        }, 'chapterExams.exam.questions'])->where('course_id', stdCourseId())->get();

        // dd($chapters);

        return view('frontend.v2.pages.student.exam.chapter_exam', compact('title', 'chapters'));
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
    public function show(Request $request, $id)
    {


        $title = "Questions For The Exam";
        $exam = Exam::with(['questions'])->findOrFail($id);

        $query = ExamQuestion::query()->where('exam_id', $exam->id);

        $examQuesations = ExamQuestion::where('exam_id', $exam->id)->first();

        // dd($exam);


        if (!empty($exam->is_random)) {
            $question = $query->inRandomOrder()->get();
        } else {
            $question = $query->orderBy('created_at', 'ASC')->get();
        }


        $studentExamDataCheck = StudentExam::where('user_id', auth()->id())->where('course_id', stdCourseId())->where('exam_id', $exam->id)->where('chapter_id', $request->chapter_id)->first();

        if ($studentExamDataCheck == null) {
            StudentExam::create([
                'user_id' => auth()->id(),
                'course_id' => stdCourseId(),
                'exam_id' => $exam->id,
                'chapter_id' => $request->chapter_id,
                'exam_start_time' => Carbon::now(),
                'total_question' => $exam->questions->count(),
                'pass_mark' => $exam->pass_mark,
                'status' => 'success',
            ]);
        }


        return view('frontend.v2.pages.student.exam.exam_questions', compact('title', 'question', 'exam'));
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //return StudentExam::findOrFail($id);



        return $studentResults = StudentExam::select(
            '*',
            DB::raw('SEC_TO_TIME(TIME_TO_SEC(exam_end_time) - TIME_TO_SEC(exam_start_time)) as diff_time')
        )
            ->orderBy('get_mark', 'desc')
            ->orderByRaw('exam_end_time - exam_start_time ASC')
            ->findOrFail($id);


        $studentIdToCalculate = 1;

        // Find the student within the collection
        $studentToCalculate = $students->firstWhere('id', $studentIdToCalculate);

        if ($studentToCalculate) {
            // Calculate the student's merit position based on marks and exam duration
            $meritPosition = $students->filter(function ($student) use ($studentToCalculate) {
                return $student->marks > $studentToCalculate->marks
                    || ($student->marks == $studentToCalculate->marks
                        && strtotime($student->exam_end_time) - strtotime($student->exam_start_time)
                        < strtotime($studentToCalculate->exam_end_time) - strtotime($studentToCalculate->exam_start_time));
            })->count() + 1;

            // Display the student's details and merit position
            echo "Name: " . $studentToCalculate->name . "<br>";
            echo "Marks: " . $studentToCalculate->marks . "<br>";
            echo "Exam Start Time: " . $studentToCalculate->exam_start_time . "<br>";
            echo "Exam End Time: " . $studentToCalculate->exam_end_time . "<br>";
            echo "Time Difference: " . $studentToCalculate->diff_time . "<br>";
            echo "Merit Position: " . $meritPosition . "<br>";
        } else {
            echo "Student not found!";
        }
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
        //
    }

    public function submitQuestions(Request $request)
    {



        $questions =  $request->except(['_token', 'exam_id']);
        $endTime = Carbon::now();
        $studentExam = StudentExam::where('user_id', auth()->id())->where('course_id', stdCourseId())->where('exam_id', $request->input('exam_id'))->first();
        $exam = Exam::withCount('questions')->findOrFail($request->input('exam_id'));

        $rightAns = 0;
        $wrongAns = 0;

        foreach ($questions as $key => $question) {
            $examQuestion = ExamQuestion::findOrFail($key);
            if ($examQuestion->answer == $question['std_given_answer']) {
                $rightAns = $rightAns + 1;
            } else {
                $wrongAns = $wrongAns + 1;
            }
            StudentExamQuestion::create([
                'student_exam_id' => $studentExam->id,
                'exam_question_id' => $key,
                'student_answer' => $question['std_given_answer'],
                'correct_answer' => $examQuestion->answer,
            ]);
        }

        $givenAsn = count($questions);

        // if ($exam->incorrect_answer == 1){
        $totalMark = $givenAsn - ($wrongAns * 1.25);
        // }else{
        //     $totalMark = $rightAns;
        // }

        $passSchore = $exam->questions_count * ($exam->pass_mark / 100);
        $eightyPersentMark = $exam->questions_count * (80 / 100);;
        $note = "";

        if ($totalMark < $passSchore) {
            $note = "Fail";
        } elseif ($totalMark > $passSchore && $totalMark < $eightyPersentMark) {
            $note = "Pass";
        } elseif ($totalMark > $eightyPersentMark && $totalMark <= $exam->questions_count) {
            $note = "Very Good";
        }



        $from_time = strtotime($studentExam->created_at);
        $to_time = strtotime($endTime);
        $time_taken = $to_time - $from_time;


        $studentExam->update([
            'exam_end_time' => $endTime,
            'time_taken' => $time_taken,
            'total_question' => $exam->questions_count,
            'given_ans' => $givenAsn,
            'correct_answer' => $rightAns,
            'wrong_answer' => $wrongAns,
            'pass_mark' => $passSchore,
            'get_mark' => $totalMark,
            'note' => $note,
        ]);

        // dd($studentExam->created_at);

        // $startDateTime = \DateTime::createFromFormat('Y-m-d H:i:s', $studentExam->created_at);
        // $endDateTime = \DateTime::createFromFormat('Y-m-d H:i:s', $studentExam->updated_at);

        return redirect()->route('student.complete-questions-result', $studentExam->id);
    }

    public function completeQuestions($id)
    { 

        // dd(stdCourseId());

        $studentExam = StudentExam::where('user_id',Auth::user()->id)->where('course_id',stdCourseId())->with(['studentExamQuestions', 'studentExamQuestions.question'])->findOrFail($id);
        
    //    dd($studentExam);

        $exam = Exam::with('questions')->findOrFail($studentExam->exam_id);
                 
     
       
        /*$studentResults = StudentExam::with(['student:id,name,image'])->select('*',
            \DB::raw('SEC_TO_TIME(TIME_TO_SEC(exam_end_time) - TIME_TO_SEC(exam_start_time)) as diff_time'))
            ->orderBy('get_mark', 'desc')
            ->orderByRaw('exam_end_time - exam_start_time ASC')
            ->get();*/


        $studentResults = StudentExam::with(['student:id,name,image'])->select(
            '*',
            DB::raw('SEC_TO_TIME(TIME_TO_SEC(exam_end_time) - TIME_TO_SEC(exam_start_time)) as diff_time')
        )
            ->orderBy('get_mark', 'desc')
            ->orderByRaw('exam_end_time - exam_start_time ASC')
            ->where('user_id', auth()->id())
            ->where('exam_id', $studentExam->exam_id)
            ->first();
        $studentInfo = User::where('id', auth()->id())->first();

        return view('frontend.v2.pages.student.exam.show_complete_exam_question', compact('exam', 'studentExam', 'studentResults', 'studentInfo'));
    }




    public function completeQuestionsRresult($id)
    {
        $studentExam = StudentExam::with(['studentExamQuestions', 'studentExamQuestions.question'])->findOrFail($id);
        $exam = Exam::with('questions')->findOrFail($studentExam->exam_id);

        /*$studentResults = StudentExam::with(['student:id,name,image'])->select('*',
            \DB::raw('SEC_TO_TIME(TIME_TO_SEC(exam_end_time) - TIME_TO_SEC(exam_start_time)) as diff_time'))
            ->orderBy('get_mark', 'desc')
            ->orderByRaw('exam_end_time - exam_start_time ASC')
            ->get();*/

        $studentResults = StudentExam::with(['student:id,name,image'])->select(
            '*',
            DB::raw('SEC_TO_TIME(TIME_TO_SEC(exam_end_time) - TIME_TO_SEC(exam_start_time)) as diff_time')
        )
            ->orderBy('get_mark', 'desc')
            ->orderByRaw('exam_end_time - exam_start_time ASC')
            ->where('user_id', auth()->id())
            ->where('exam_id', $studentExam->exam_id)
            ->first();
        $studentInfo = User::where('id', auth()->id())->first();

        return view('frontend.v2.pages.student.exam.show_complete_exam_question_result', compact('exam', 'studentExam', 'studentResults', 'studentInfo'));
    }


    public function discussionGroup(){

        $title = "Discussion Group";
        return view('frontend.v2.pages.student.exam.discussion_group', compact('title'));
    }
}
