<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReviewRequest;
use App\Models\Category;
use App\Models\ChapterExam;
use App\Models\Contact;
use App\Models\CountVisit;
use App\Models\Course;
use App\Models\CourseDetails;
use App\Models\CourseOpinion;
use App\Models\Exam;
use App\Models\ExamQuestion;
use App\Models\Faq;
use App\Models\FreeClass;
use App\Models\FreeVideo;
use App\Models\Opinion;
use App\Models\Pdf;
use App\Models\Review;
use App\Models\Slider;
use App\Models\StudentExam;
use App\Models\Tutorial;
use App\Models\StudentExamQuestion;
use App\Models\StudentExamQuestionFree;
use App\Models\StudentFreeExam;
use App\Models\Tag;
use App\Models\Teacher;
use App\Models\User;
use App\Models\Video;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use App\Models\BusinessSetting;

use function Brick\Math\toInt;

class HomeContoller extends Controller
{
    public function home()
    {
        
        // CountVisit::increment('count');
        $title = "Home";
        $tags = Tag::with('publishedCourse')->orderBy('serial', 'ASC')->where('status', true)->latest()->get();
        
       
        // if (Auth::user()) {

        //     $userDatas = User::with('approvedCourses', 'approvedCourses.courseDetails:id,course_id,enrollment_validity')
        //         ->findOrFail(Auth::id());

        //     $category = $userDatas->approvedCourses->pluck('id')->toArray();
        //     $categoryIdsToExclude = $category; // Replace with your $category array

        //     $categories = Category::with(['publishedCourses' => function ($query) use ($categoryIdsToExclude) {
        //         $query->whereNotIn('id', $categoryIdsToExclude);
        //     }, 'publishedCourses.courseDetails'])->get();
        // } else {

        $courses = Course::where('status', 'publ$category[0]ished')->latest()->paginate(20);
        $categories = Category::with(['publishedCourses', 'publishedCourses.courseDetails'])->orderBy('serial', 'ASC')->where('status', true)->get();
        // }


        $available_course = Course::where('status', 'published')->latest()->take(10)->get(['id', 'slug', 'title', 'image']);
        $teachers = Teacher::where('status', 1)->get();
        $sliders = Slider::where('status', 'published')->orderBy('serial', 'ASC')->get();
        $opinions = Opinion::latest()->get();
        
        
    $aboutImage = BusinessSetting::where('type', 'about_image')->first();

        return view('frontend.v2.pages.home.home', compact('title', 'tags', 'sliders', 'categories', 'available_course', 'teachers', 'aboutImage', 'opinions'));
    }

    public function allCourse($all)
    {

        $category = null;
        if ($all == 'all') {

            // if (Auth::user()) {

            //     $userDatas =  User::with('approvedCourses', 'approvedCourses.courseDetails:id,course_id,enrollment_validity')->findOrFail(Auth::id());

            //     foreach ($userDatas->approvedCourses as $userData) {
            //         # code...
            //         $excludeIds[] = $userData->id;

            //         if ($userData) {
            //             $courses = Course::where('status', 'published')->whereNotIn('id', $excludeIds)->latest()->paginate(20);
            //         }
            //     }


            //     if ($userDatas->approvedCourses->isEmpty()) {
            //         $courses = Course::where('status', 'published')->latest()->paginate(20);
            //     }
            // } else {
            $courses = Course::where('status', 'published')->latest()->paginate(20);
            // }
        } else {
            $category = Category::where('status', true)->where('slug', $all)->first();
            $courses = Course::where('status', 'published')->where('category_id', $category->id)->latest()->paginate(20);
        }
        $title = "All Category Course";
        $categories = Category::where('status', true)->latest()->limit(10)->get(['id', 'name', 'slug']);

        return view('frontend.v2.pages.course.category_course', compact('title', 'categories', 'category', 'courses'));
    }


    public function tutorial()
    {
        $tutorials = Tutorial::orderBy('serial', 'ASC')->get();

        return view('frontend.v2.pages.course.tutorial', compact('tutorials'));
    }


    public function courseSearch(Request $request)
    {
        $title = "Searching Courses";
        $courses = Course::search($request->query)->where('status', 'published')->latest()->paginate(20);
        return view('frontend.v2.pages.course.searching_course', compact('title', 'courses'));
    }

    public function details($slug)
    {
        $course = Course::with(['courseDetails', 'teachers', 'chapters' => function ($query) {
            return $query->orderBy('serial', 'ASC');
        }, 'chapters.videos' => function ($query) {
            return $query->orderBy('serial', 'ASC');
        }, 'chapters.chapterExams.exam', 'users'])->where('slug', $slug)->first();
        $title = "Details - " . $course->title;


        $reviews = $course->reviews()->where('status', 1)->orderBy('rating', 'DESC')->get();

        //   dd( $reviews);


        if (optional($course->courseDetails)->total_course_students) {
            $total_enrols = $course->courseDetails->total_course_students + $course->users->count();
        } else {
            $total_enrols =  $course->users->count();
        }


        $course->update([
            'view_count' => $course->view_count + 1,
        ]);

        // $shearLink = url($slug);
        $shearLink = url('details/' . $slug);

        $related_courses = Course::where('category_id', $course->category->id)->where('status', 'published')->whereNotIn('id', [$course->id])->inRandomOrder()->limit(4)->get();

        $courseOpinions = CourseOpinion::where('course_id', $course->id)->get();


        $pdfs = Pdf::where('course_id', $course->id)->get();

        $tutorials = Tutorial::orderBy('serial', 'ASC')->get();

        return view('frontend.v2.pages.course.details', compact('title', 'course', 'total_enrols', 'related_courses', 'shearLink', 'courseOpinions', 'reviews', 'pdfs', 'tutorials'));
    }

    public function tagCourse($id)
    {
        $title = "All Tag Course";
        $categories = Category::where('status', true)->latest()->limit(10)->get(['id', 'name', 'slug']);


        $courses = Course::where('tag_id', $id)->paginate(20);
        return view('frontend.v2.pages.course.category_course', compact('title', 'categories', 'courses'));
    }

    public function teacherCourse($id)
    {

        $categories = Category::where('status', true)->latest()->limit(10)->get(['id', 'name', 'slug']);
        $teacher = Teacher::with('courses')->findOrFail($id);
        $courses = $teacher->courses()->paginate(10);
        $title = $teacher->name . " Course";

        return view('frontend.v2.pages.course.category_course', compact('title', 'categories', 'courses'));
    }

    public function teacherProfil($id)
    {
           
        $teacher = Teacher::findOrFail($id);
        return view('frontend.v2.pages.course.teacher_profile',compact('teacher'));
    }


    public function video($id, $slug)
    {
        $title = "Show Video";
        $course = Course::with(['courseDetails', 'category', 'chapters' => function ($query) {
            return $query->orderBy('serial', 'ASC');
        }, 'chapters.videos' => function ($query) {
            return $query->orderBy('serial', 'ASC');
        }, 'videos', 'users'])->where('slug', $slug)->first();
        $playVideo = Video::findOrFail($id);
        return view('frontend.v2.pages.course.show_video', compact('title', 'course', 'playVideo'));
    }

    public function exam($id, $slug)
    {
        $chapterExam =  ChapterExam::findOrFail($id);

        return view('frontend.v2.pages.exam.free_exam', compact('id', 'slug', 'chapterExam'));
    }

    public function freeExamStore(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'phone' => 'required',
            'institute' => 'required',
        ]);

        $course = Course::where('slug', $request->input('courseSlug'))->first();

        $student = StudentFreeExam::create([
            'course_id' => $course->id,
            'chapter_exam_id' => (int)($request->input('chapterExamId')),
            'name' => $request->input('name'),
            'phone' => $request->input('phone'),
            'institute' => $request->input('institute'),
            'start_time' => Carbon::now(),
        ]);

        // dd($student);

        $studentId = $student->id;
        $chapterExam = ChapterExam::findOrFail($request->input('chapterExamId'));
        $exam = Exam::with(['questions'])->findOrFail($chapterExam->exam_id);

        return view('frontend.v2.pages.exam.student_free_exam', compact('studentId', 'exam'));
    }
    public function freeExamResult(Request $request)
    {

        $id = $request->exam_id;

        $questions =  $request->except(['_token', 'exam_id', 'studentId', 'checkExamValidate']);
        $endTime = Carbon::now();
        $exam = Exam::withCount('questions')->findOrFail($request->input('exam_id'));
        $student = StudentFreeExam::findOrFail($request->input('studentId'));

        // dd($request->all());

        $rightAns = 0;
        $wrongAns = 0;

        // if ($request->checkExamValidate == 1) {

        foreach ($questions as $key => $question) {
            $examQuestion = ExamQuestion::findOrFail($key);
            if ($examQuestion->answer == $question['std_given_answer']) {
                $rightAns = $rightAns + 1;
            } else {
                $wrongAns = $wrongAns + 1;
            }
            $studentExamQuestionFree =  StudentExamQuestionFree::create([
                'student_exam_id_free' => $student->id,
                'exam_question_id' => $key,
                'student_answer' => $question['std_given_answer'],
                'correct_answer' => $examQuestion->answer,
            ]);
        }
        // }
        $givenAsn = count($questions);

        // if ($exam->incorrect_answer == 1){
        $totalMark = $givenAsn - ($wrongAns * 1.25);
        // }else{
        //     $totalMark = $rightAns;
        // }

        // dd($totalMark, $givenAsn, $wrongAns);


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

        // dd($rightAns, $wrongAns, $totalMark, $givenAsn);
        // if ($request->checkExamValidate) {

        $student->update([
            'exam_id' => $exam->id,
            'total_mark' => $exam->questions_count,
            'get_mark' => $totalMark,
            'pass_mark' => $passSchore,
            'given_ans' => $givenAsn,
            'wrong_ans' => $wrongAns,
            'right_ans' => $rightAns,
            'end_at' => $endTime,
            'note' => $note,
        ]);

        // }

        $studentExam = StudentFreeExam::with(['studentExamQuestions', 'studentExamQuestions.question'])->findOrFail($student->id);

        $exam = Exam::with('questions')->findOrFail($studentExam->exam_id);

        /*$studentResults = StudentExam::with(['student:id,name,image'])->select('*',
            \DB::raw('SEC_TO_TIME(TIME_TO_SEC(exam_end_time) - TIME_TO_SEC(exam_start_time)) as diff_time'))
            ->orderBy('get_mark', 'desc')
            ->orderByRaw('exam_end_time - exam_start_time ASC')
            ->get();*/

        $studentResults = StudentFreeExam::select(
            '*',
            DB::raw('SEC_TO_TIME(TIME_TO_SEC(end_at) - TIME_TO_SEC(created_at)) as diff_time')
        )
            ->orderBy('get_mark', 'desc')
            ->orderByRaw('end_at - created_at ASC')
            ->where('exam_id', $studentExam->exam_id)
            ->first();

        // dd($studentResults);
        // $studentInfo = User::where('id', auth()->id())->first(); 



        return view('frontend.v2.pages.student.exam.show_complete_exam_question_free', compact('exam', 'student', 'studentExam', 'studentResults', 'wrongAns', 'rightAns', 'totalMark', 'givenAsn'));
        // return redirect()->route('frontend.v2.free-exam-end',$student->id);
    }

    public function freeExamEnd($id)
    {
        $student = StudentFreeExam::with(['course'])->findOrFail($id);
        return view('frontend.v2.pages.exam.exam_result', compact('student'));
    }

    public function applyCopon(Request $request)
    {
        return $request;
    }

    public function instructors()
    {
        $title = "All Instructors";
        $teachers = Teacher::where('status', true)->paginate(20);
        return view('frontend.v2.pages.instructor.instructor', compact('title', 'teachers'));
    }

    public function ourServices()
    {
        $title = "Our Services";
        return view('frontend.v2.pages.footer.our_services', compact('title'));
    }
    public function refundPolicy()
    {
        $title = "Refund Policy";
        return view('frontend.v2.pages.footer.refund_policy', compact('title'));
    }
    public function privacyPolicy()
    {
        $title = "Privacy Policy";
        return view('frontend.v2.pages.footer.privacy_policy', compact('title'));
    }
    public function rules()
    {
        $title = "Rules";
        return view('frontend.v2.pages.footer.rules', compact('title'));
    }
    public function community()
    {
        $title = "Community";
        return view('frontend.v2.pages.footer.community', compact('title'));
    }

    public function disclaimer()
    {
        $title = "Disclaimer";
        return view('frontend.v2.pages.footer.disclaimer', compact('title'));
    }

    public function noticeBoard()
    {
        $title = "Notice Board";
        return view('frontend.v2.pages.footer.notice_board', compact('title'));
    }

    public function joinAsTeacher()
    {
        $title = "Join As A Teacher";
        return view('frontend.v2.pages.footer.join_as_teacher', compact('title'));
    }

    public function carrier()
    {
        $title = "Career";
        return view('frontend.v2.pages.footer.carrier', compact('title'));
    }

    public function dropCv()
    {
        $title = "Drop CV";
        return view('frontend.v2.pages.footer.drop_cv', compact('title'));
    }

    public function contact()
    {
        $title = "Contact us";
        return view('frontend.v2.pages.contract.contract', compact('title'));
    }
    public function contactMessage(Request $request)
    {
        // Validate the input
        $request->validate([
            'first_name' => 'required|string|max:255',
            'topic' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                function ($attribute, $value, $fail) {
                    if (!preg_match('/@(gmail\.com|yahoo\.com|hotmail\.com|outlook\.com)$/', $value)) {
                        $fail("The {$attribute} must be a valid email with @gmail.com, @yahoo.com, @hotmail.com, or @outlook.com.");
                    }
                },
            ],
            'phone' => 'required|string|max:15',
            'message' => 'required|string|max:1000',
        ]);


        $ipAddress = $request->ip();

        $locationData = Http::get("http://ipinfo.io/{$ipAddress}/json")->json();
        // Store the contact message in the database
        Contact::create([
            'first_name' => $request->input('first_name'),
            'topic' => $request->input('topic'),
            'email' => $request->input('email'),
            'phone' => $request->input('phone'),
            'message' => $request->input('message'),
            'ip_address' => $ipAddress,
            'location' =>  json_encode($locationData),
        ]);

        // Display success message and redirect back
        toast('Thank you for reaching out! Your message is on its way to us, and we’ll respond as soon as possible.', 'success');
        return back();
    }

    public function faq()
    {
        $title = "Frequently Asked Questions";
        $faqs = Faq::orderBy('serial', 'ASC')->get();
        return view('frontend.v2.pages.footer.faq', compact('title', 'faqs'));
    }

    public function submitCourseReview(Request $request)
    {

        $user = Auth::user();
        if ($request->delete) {
            $deleteReview = Review::where('course_id', $request->course_id)->where('user_id', $user->id)->first();
            if ($deleteReview) {
                $deleteReview->delete();
                toast('Your Review Has been deleted From The Product. Thank You.', 'success');
            }
        } else {

            if (count($user->reviews->where('course_id', $request->course_id)) > 0) {
                $data['course_id'] = $request->course_id;
                $data['rating'] = $request->rating;
                $data['review'] = $request->review;
                $data['status'] = 1;
                $user->reviews()->update($data);
            } else {
                $user->reviews()->create($request->all());
            }
            toast('Your Review Has been Submitted Successfully. Thank You.', 'success');
        }

        // dd(count($user->reviews->where('course_id',$request->course_id)));

        return back();
    }

    public function showFreeclass(Request $request, $slug)
    {
        $id = $request->query('id');
        $freeClass = FreeClass::with('video')->where('id', $id)->first();


        return view('frontend.v2.pages.course.freeclass', compact('freeClass'));
    }

    public function showSingleFreeclass(Request $request, $slug)
    {
        $id = $request->query('id');
        $freeVideo = FreeVideo::where('id', $id)->first();
        return view('frontend.v2.pages.course.freesingleclass', compact('freeVideo'));
    }

    public function showFreeMenu(Request $request)
    {      
       
        return view('frontend.v2.pages.course.freeclassnemu');
    }
}
