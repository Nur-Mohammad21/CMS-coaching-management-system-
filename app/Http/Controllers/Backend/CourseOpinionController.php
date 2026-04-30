<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseOpinion;
use Illuminate\Http\Request;

class CourseOpinionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = "Student Opninons";
        $course = Course::findOrFail(courseId());
        $opinions = CourseOpinion::where('course_id',courseId())->orderBy('serial','ASC')->get();
        return view('backend.admin.pages.course.opninon.index',compact('title','opinions','course'));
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
        CourseOpinion::create([
           'course_id'=>courseId(),
           'serial'=>$request->serial,
           'image'=>uploadImage($request),
           'description'=>$request->description,
        ]);

        toast('Created Success','success');
        return back();
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $title = "Course Opinion";
        $opinion = CourseOpinion::findOrFail($id);
        return view('backend.admin.pages.course.opninon.edit',compact('title','opinion'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {


        $opinion = CourseOpinion::findOrFail($id);
        $opinion->update([
            'course_id'=>courseId(),
            'serial'=>$request->serial,
            'image'=>uploadImage($request,$opinion->image),
            'description'=>$request->description,
        ]);

        toast('Update Success','success');
        return redirect()->route('admin.course-opinion.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $opinion = CourseOpinion::findOrFail($id);
        if (!empty($opinion->image)) {
            deleteImage($opinion->image);
        }
        $opinion->delete();

        toast('Delete Success','success');
        return back();
    }
}
