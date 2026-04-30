<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseRatingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = "Course Rating";
        $courses = Course::orderby('id', 'desc')->get();
        $course = Course::findOrFail(courseId());
        $user = User::where('id',Auth::id())->first();
        $rattings = Review::where('course_id', courseId())->get();

        return view('backend.admin.pages.rating.index', compact('title', 'course', 'rattings', 'courses','user'));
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
    public function show(string $id)
    {
        $ratingSupend = Review::where('id', $id)->first();
        $ratingSupend->status = 0;
        $ratingSupend->save();
        toast('Student Rating List  Suspend Success', 'success');
        return back();
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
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
        $ratingDelete = Review::where('id', $id)->first();
        $ratingDelete->delete();
        toast('Student Rating List Delete Success', 'success');
        return back();
    }

    public function ratingActive($id)
    {
        $ratingActive = Review::where('id', $id)->first();
        $ratingActive->status = 1;
        $ratingActive->save();
        toast('Student Rating List Active Success', 'success');
        return back();
    }

    public function courseSelect(Request $request){
          
        $updateSelectCourse = User::where('id',Auth::id())->first();
        $updateSelectCourse->selected_course_id = $request->course_id;
        $updateSelectCourse->save();
        toast('Student Rating List Active Success', 'success');
        return back();
       
    }
}
