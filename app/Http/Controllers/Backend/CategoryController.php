<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Complain;
use App\Models\Course;
use App\Models\CourseChapter;
use App\Models\CourseDetails;
use App\Models\CourseFeture;
use App\Models\Enrole;
use App\Models\FBGroupAccessCode;
use App\Models\Pdf;
use App\Models\Post;
use App\Models\StudentExam;
use App\Models\StudentExamQuestion;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = "All Category"; 
        $categories = Category::latest()->get();
        return view('backend.admin.pages.category.index', compact('title', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = "Create Category";
        return view('backend.admin.pages.category.create', compact('title'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (invalidPermission("Category.Create")) {
            return redirect()->back();
        }

        $this->validate($request, [
            'name' => 'required',
            'serial' => 'required',
        ]);

        Category::create([
            'name' => $request->input('name'),
            'slug' => Str::slug($request->input('name')),
            'serial' => $request->input('serial'),
            'status' => true,
        ]);

        toast('Category Created', 'success');
        return redirect()->route('admin.category.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        $category->update([
            'status' => $category->status == 1 ? 0 : 1,
        ]);

        toast('Status Updated', 'success');
        return redirect()->route('admin.category.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        $title = "Edit Category";
        return view('backend.admin.pages.category.edit', compact('title', 'category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $this->validate($request, [
            'name' => 'required',
        ]);
        $category->update([
            'name' => $request->input('name'),
            'slug' => Str::slug($request->input('name')),
            'serial' => $request->input('serial'),
            'status' => $category->status,
        ]);
        toast('Category Updated... :)', 'success');
        return redirect()->route('admin.category.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        $courses = Course::where('category_id', $category->id)->get();


        if ($courses) {
            foreach ($courses as $course) {
                $course_details = CourseDetails::where('course_id', $course->id)->first();
                $chapters = CourseChapter::where('course_id', $course->id)->get();
                $videos = Video::where('course_id', $course->id)->get();
                $pdfs = Pdf::where('course_id', $course->id)->get();
                $posts = Post::where('course_id', $course->id)->get();
                $complains = Complain::where('course_id', $course->id)->get();
                $comments = Comment::where('course_id', $course->id)->get();
                $enroles = Enrole::where('course_id', $course->id)->get();
                $fb_access_code = FBGroupAccessCode::where('course_id', $course->id)->get();
                $studentExams = StudentExam::where('course_id', $course->id)->get();

                if ($course_details) {
                    if ($course_details->image) {
                        deleteImage($course_details->image);
                    }
                    $course_details->delete();
                }
                $courseFetures = CourseFeture::where('course_id', $course->id)->get();
                foreach ($courseFetures as $feture) {
                    $feture->delete();
                }
                if ($videos) {
                    foreach ($videos as $video) {
                        $video->delete();
                    }
                }

                if ($chapters) {
                    foreach ($chapters as $chapter) {
                        $chapter->delete();
                    }
                }
                if ($pdfs) {
                    foreach ($pdfs as $pdf) {
                        if ($pdf->pdf) {
                            @unlink($pdf->pdf);
                        }
                        $pdf->delete();
                    }
                }
                if ($posts) {
                    foreach ($posts as $post) {
                        if ($post->image) {
                            deleteImage($post->image);
                        }
                        $post->delete();
                    }
                }
                if ($complains) {
                    foreach ($complains as $complain) {
                        $complain->delete();
                    }
                }
                if ($comments) {
                    foreach ($comments as $comment) {
                        if ($comment->image) {
                            deleteImage($comment->image);
                        }
                        $comment->delete();
                    }
                }
                if ($fb_access_code) {
                    foreach ($fb_access_code as $code) {
                        $code->delete();
                    }
                }

                if ($enroles) {
                    foreach ($enroles as $enrole) {
                        $enrole->delete();
                    }
                }

                if($studentExams){
                    foreach ($studentExams as  $studentExam) {
                        # code...
                        $studentExamWuesations = StudentExamQuestion::where('student_exam_id',$studentExam->id)->get();
                        if($studentExamWuesations){
                            foreach($studentExamWuesations as $studentExamWuesation){
                                $studentExamWuesation->delete();
                            }
                        }
                        $studentExam->delete();
                    }
                   }
                if ($course->image) {
                    deleteImage($course->image);
                }
                $course->teachers()->detach();
                $course->delete();
            }
        }

        $category->delete();
        toast('Category Deleted', 'success');
        return redirect()->back();
    }
}
