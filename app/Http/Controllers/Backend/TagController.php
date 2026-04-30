<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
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
use App\Models\Tag;
use App\Models\Video;
use Illuminate\Http\Request;

class TagController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = "All Available Tags";
        $tags = Tag::orderBy('serial', 'ASC')->get();
        return view('backend.admin.pages.tag.index', compact('title', 'tags'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = "Create Tag";
        return view('backend.admin.pages.tag.create', compact('title'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request)
    {

        $this->validate($request, [
            'name' => 'required',
            'serial' => 'required',
        ]);

        Tag::create([
            'name' => $request->input('name'),
            'serial' => $request->input('serial')
        ]);

        toast('Tag Created', 'success');
        return redirect()->route('admin.tag.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $tag = Tag::findOrFail($id);
        $tag->update([
            'status' => $tag->status == 1 ? 0 : 1,
        ]);

        toast('Status Updated', 'success');
        return redirect()->route('admin.tag.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $title = "Tag Edit";
        $tag = Tag::findOrFail($id);
        return view('backend.admin.pages.tag.edit', compact('title', 'tag'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $this->validate($request, [
            'name' => 'required',
        ]);

        Tag::findOrFail($id)->update([
            'name' => $request->input('name'),
            'serial' => $request->input('serial')
        ]);

        toast('Tag Updated', 'success');
        return redirect()->route('admin.tag.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $courses = Course::where('tag_id', $id)->get();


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
                $courseFetures = CourseFeture::where('course_id', $course->id)->get();

                $studentExams = StudentExam::where('course_id', $course->id)->get();
                //   dd($courseFetures);
                if ($courseFetures) {

                    foreach ($courseFetures as $courseFeture) {
                        $courseFeture->delete();
                    }
                }

                if ($course_details) {
                    if ($course_details->image) {
                        deleteImage($course_details->image);
                    }
                    $course_details->delete();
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

                // dd($fb_access_code);

                if ($fb_access_code) {
                    foreach ($fb_access_code as $code) {
                        $code->delete();
                    }
                }


                if ($enroles) {
                    foreach ($enroles as $enrole) {

                        $fbAccessCodes = FBGroupAccessCode::where('enrole_id', $enrole->id)->get();
                        if ($fbAccessCodes) {
                            foreach ($fbAccessCodes as $fbAccessCode) {
                                $fbAccessCode->delete();
                            }
                        }

                        $enrole->delete();
                    }
                }

                if ($course->image) {
                    deleteImage($course->image);
                }

                if ($course->teachers()) {
                    $course->teachers()->detach();
                }
                if ($course) {
                    $course->delete();
                }
            }
        }


        $tag = Tag::query()->findOrFail($id);
        $tag->delete();

        toast('Tag Deleted', 'success');
        return back();
    }
}
