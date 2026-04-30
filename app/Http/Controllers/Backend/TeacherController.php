<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TeacherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (Auth::user()->type !== 'super_admin') {
            return redirect()->back();
        }
        $title = "Teachers List";
        $teachers = Teacher::latest()->get();
        return view('backend.admin.pages.teacher.index',compact('title','teachers'));
    }
    public function teacherIndex()
    {
        
        $title = "Teachers List";
        $teachers = Teacher::where('role', 'teacher')->latest()->get();
        return view('frontend.faculty.index',compact('title','teachers'));
    }
    public function teacherStaff()
    {
        
        $title = "Staff List";
        $teachers = Teacher::where('role', 'staff')->latest()->get();
        return view('frontend.faculty.staff',compact('title','teachers'));
    }
    public function faq()
    {
        
        return view('frontend.faq');
    }
    public function about()
    {
        return view('frontend.about.about');
    }
    public function courseslist()
    {
        $courses = Course::where('is_delete', 0)->get();
        // dd($courses);
        return view('frontend.course.course', compact('courses'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (Auth::user()->type !== 'super_admin') {
            return redirect()->back();
        }
        $title = "Create A New Teacher";
        return view('backend.admin.pages.teacher.create',compact('title'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {      
        //  dd($request->all());

        if (Auth::user()->type !== 'super_admin') {
            return redirect()->back();
        }

        $this->validate($request,[
           'name'=>'required',
           'image'=>'required',
        ]);

        Teacher::create([
            'name'=>$request->input('name'),
            'role'=>$request->input('role'),
            'line2'=>$request->input('line2'),
            'line3'=>$request->input('line3'),
            'line4'=>$request->input('line4'),
            'line5'=>$request->input('line5'),
            'serial'=>$request->input('serial'),
            'educations'=>$request->input('educations'),
            'teaching'=>$request->input('teaching'),
            'professional'=>$request->input('professional'),
            'research'=>$request->input('research'),
            'skills'=>$request->input('skills'),
            'extracurricular'=>$request->input('extracurricular'),
            'awards'=>$request->input('awards'),
            'experience'=>$request->input('experience'),
            'books'=>$request->input('books'),
            'experience_year'=>$request->input('experience_year'),
            'students_taught'=>$request->input('students_taught'),
            'full_complete_courses'=>$request->input('full_complete_courses'),
            'description'=>$request->input('description'),
            'image'=>uploadImage($request),
            'fb_page'=>$request->input('fb_page'),
            'youtube_channel'=>$request->input('youtube_channel')
        ]);
        toast('Teacher Created Successfully....','success');
        return redirect()->route('admin.teacher.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Teacher $teacher)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Teacher $teacher)
    {
        if (Auth::user()->type !== 'super_admin') {
            return redirect()->back();
        }

        $title = "Edit Teacher";
        return view('backend.admin.pages.teacher.edit',compact('title','teacher'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Teacher $teacher)
    {  
        // dd($request->all());
        if (Auth::user()->type !== 'super_admin') {
            return redirect()->back();
        }
        $this->validate($request,[
            'name'=>'required',
        ]);
        $teacher->update([
            'name'=>$request->input('name'),
            'line2'=>$request->input('line2'),
            'line3'=>$request->input('line3'),
            'line4'=>$request->input('line4'),
            'line5'=>$request->input('line5'),
            'serial'=>$request->input('serial'),
            'image'=>uploadImage($request,$teacher->image),
            'fb_page'=>$request->input('fb_page'),
            'educations'=>$request->input('educations'),
            'teaching'=>$request->input('teaching'),
            'professional'=>$request->input('professional'),
            'research'=>$request->input('research'),
            'skills'=>$request->input('skills'),
            'extracurricular'=>$request->input('extracurricular'),
            'awards'=>$request->input('awards'),
            'experience'=>$request->input('experience'),
            'books'=>$request->input('books'),
            'experience_year'=>$request->input('experience_year'),
            'students_taught'=>$request->input('students_taught'),
            'full_complete_courses'=>$request->input('full_complete_courses'),
            'description'=>$request->input('description'),
            'youtube_channel'=>$request->input('youtube_channel')
        ]);
        toast('Teacher Update Successfully.....','success');
        return redirect()->route('admin.teacher.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Teacher $teacher)
    {
        if (Auth::user()->type !== 'super_admin') {
            return redirect()->back();
        }

        deleteImage($teacher->image);
        $teacher->delete();
        toast('Teacher Deleted Successfully done...', 'success');
        return back();
    }
}
