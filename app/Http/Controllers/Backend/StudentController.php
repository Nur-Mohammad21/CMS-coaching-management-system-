<?php

namespace App\Http\Controllers\Backend;

use App\Exports\StudentDatabaseExport;
use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrole;
use App\Models\FBGroupAccessCode;
use App\Models\Student;
use App\Models\UserVideo;
use App\Models\CourseChapter;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // if (invalidPermission('Student.List')){
        //     return  redirect()->back();
        // }
        
        $title ="Student Database";
        $course =  Course::with('users','payment')->findOrFail(courseId());
   
        $courses = Course::all();

        return view('backend.admin.pages.student.index',compact('course','title','courses'));
    }

    public function databaseDownload()
    {
        $course = Course::with('users')->findOrFail(courseId());
        $title ="Download Student Database";
        return view('backend.admin.pages.student.download',compact('title','course'));
    }

    public function studentOpinion()
    {
        return view('backend.admin.pages.student.student_opinion');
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
    public function show(Student $student)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        //
    }

    public function fbGroupAccessCode()
    {
        $title = "Facebook Group Access Code";

        $courses = Course::with('fbAccessCode')->get();
        //$codes = FBGroupAccessCode::with(['user'])->where('course_id',courseId())->where('status','published')->get();
        //$course = Course::findOrFail(courseId());
        return view('backend.admin.pages.fb_group_access_code.fb_group_access_code',compact('title','courses'));
    }

    public function courseFbGroupAccessCode($id)
    {
        $title = "Facebook Group Access Code";
        $courses = Course::with('fbAccessCode')->get();
        $selectCourse = Course::with('fbAccessCode.user')->findOrFail($id);
        return view('backend.admin.pages.fb_group_access_code.fb_group_access_code',compact('title','courses','selectCourse'));
    }

    public function fbGroupAccessCodeDelete($id)
    {
        FBGroupAccessCode::findOrFail($id)->delete();

        toast('Code Delete Successfully','success');
        return back();
    }

    public function classAttendance()
    {
        $title = "Attendance";
        $course = Course::with(['users','videos','userVideos','chapters','exams'])->findOrFail(courseId());
          
       
      
        return view('backend.admin.pages.attendance.index',compact('title','course'));
    }
    public function progressReportView($id)
    {      
        
        $title = "Progress Report";
        //$course = Course::with(['users','userVideos','chapters','exams'])->findOrFail(courseId());
        $user = User::findOrFail($id);

      
        //$student = Enrole::findOrFail($id);
        $chapters = CourseChapter::with(['chapterExams' => function ($query) {
            $query->orderBy('serial', 'ASC');
        }, 'chapterExams.exam.questions'])->where('course_id', courseId())->get();
           
       
        $course = Course::with(['chapters','videos','users'])->findOrFail(courseId());
        // dd($course);
        $studentVideos = UserVideo::where('user_id',$id)->where('course_id',courseId())->get()->groupBy('video_id');
        $exams = CourseChapter::with(['chapterExams'])->where('course_id',courseId())->get();
        
        return view('backend.admin.pages.attendance.progress-report-view',compact('title','user','chapters','course','studentVideos','exams'));
    }
    public function progressReportDwonload($id)
    {
        $title = "Progress Report Download";
        $user = User::findOrFail($id);
    
        $chapters = CourseChapter::with(['chapterExams' => function ($query) {
            $query->orderBy('serial', 'ASC');
        }, 'chapterExams.exam.questions'])->where('course_id', courseId())->get();
           

        $title = "Progress Report Print";
        $course = Course::with(['chapters','videos','users'])->findOrFail(courseId());
        $studentVideos = UserVideo::where('user_id',$id)->where('course_id',courseId())->get()->groupBy('video_id');

        $exams = CourseChapter::with(['chapterExams'])->where('course_id',courseId())->get();
        return view('backend.mydownload',compact('title','course','user','chapters','studentVideos','exams'));



    }
}
