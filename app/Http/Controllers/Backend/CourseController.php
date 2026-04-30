<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\ChapterExam;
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
use App\Models\Teacher;
use App\Models\User;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use function Symfony\Component\String\Slugger\slug;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return true;
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (invalidPermission('Course.Create')) {
            return redirect()->back();
        }
        
        $title = "Create A New Course";
        $tags = Tag::where('status', true)->orderBy('id', 'ASC')->get();
        $categories = Category::where('status', true)->orderBy('id', 'ASC')->get();
        $teachers = Teacher::where('status', true)->orderBy('id', 'ASC')->get();
        return view('backend.admin.pages.course.create', compact('title', 'tags', 'categories', 'teachers'));

        //return view('backend.admin.pages.course.create',compact('title','tags','categories','teachers'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request)
    {
        // dd($request->all());
        //Save Course Content 
        $course = Course::create([
            'user_id' => Auth::id(),
            'title' => $request->input('title'),
            'slug' => Str::slug($request->input('title')),
            'category_id' => $request->input('category_id'),
            // 'image' => courseImage($request),
            'image' => uploadImage($request),
            'regular_course_fee' => $request->input('regular_course_fee'),
            'discount_fee' => $request->input('discount_fee') ?? 0,
            'status' => 'pending',
        ]);

        //Create Course Teachers
        $course->teachers()->attach($request->input('teachers_id'));

        //Create Course Details
        CourseDetails::create([
            'user_id' => Auth::id(),
            'course_id' => $course->id,
            'image' => uploadImage($request),
            'total_course_students' => $request->input('total_course_students'),
            'course_duration' => $request->input('course_duration'),
            'recorded_class_video' => $request->input('recorded_class_video'),
            'live_classes' => $request->input('live_classes'),
            'live_class_time' => $request->input('live_class_time'),
            'total_class_hours' => $request->input('total_class_hours'),
            'mcq_exams' => $request->input('mcq_exams'),
            'weekly_exams' => $request->input('weekly_exams'),
            'paper_final_exams' => $request->input('paper_final_exams'),
            'class_recorded' => $request->filled('class_recorded'),
            'live_class_method' => $request->input('live_class_method'),
            'course_buy_video' => $request->input('course_buy_video'),
            'course_description' => $request->input('course_description'),
            'fb_private_discussion_group' => $request->input('fb_private_discussion_group'),
            'course_introduction_video' => $request->input('course_introduction_video'),
            'enrollment_validity' => $request->input('enrollment_validity'),
            'video_view_permit' => $request->input('video_view_permit'),
        ]);


        toast('Course Create Successfully ... :)', 'success');
        return redirect()->route('admin.dashboard');
    }

    /**
     * Display the specified resource.
     */
    public function show(Course $course)
    {
        return view('backend.admin.pages.course.show', compact('course'));
    }

    public function previewCourse()
    {
        $slug =  Course::findOrFail(courseId(), ['id', 'slug'])->slug;

        return redirect()->route('frontend.v2.details', $slug);

        $course = Course::with(['courseDetails', 'category', 'chapters' => function ($query) {
            return $query->orderBy('serial', 'DESC');
        }, 'chapters.videos', 'videos'])->findOrFail(courseId());
        if ($course->courseDetails) {
            return view('backend.admin.pages.course.preview', compact('course'));
        } else {
            toast('First Create Course Details First.....', 'warning');
            return  redirect()->back();
        }
    }

    public function edit(Course $course)
    {
        return $course;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Course $course)
    {
        return $course;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Course $course)
    {
        return $course;
    }

    public function editCourse()
    { 
        $title = 'Add/Edit Course Content';
        $course = Course::findOrFail(courseId());
        return view('backend.admin.pages.course.edit_content',compact('title','course'));
    }

    public function published()
    {
        $course =  Course::findOrFail(courseId());
        $course->update([
            'status' => 'published',
        ]);

        $enroles = Enrole::where('course_id', courseId())->get();
        foreach ($enroles as $key => $enrole) {

            $enrole->update([
                'status' => 'approve',
            ]);
        }

        toast('congratulation !!! Your Course Published Successfully 	👏	👏	👏....', 'success');
        return redirect()->route('admin.dashboard');
    }
    public function disable()
    {
        dd('aaa');
        $course =  Course::findOrFail(courseId());
        $course->update([
            'status' => 'disable',
        ]);

        $enroles = Enrole::where('course_id', courseId())->get();

        foreach ($enroles as $key => $enrole) {

            $enrole->update([
                'status' => 'inactive',
            ]);
        }

        toast('Your Course Disable Successfully...', 'success');
        return redirect()->route('admin.dashboard');
    }


    public function enable()
    {
        $course =  Course::findOrFail(courseId());
        $course->update([
            'status' => 'published',
        ]);

        $enroles = Enrole::where('course_id', courseId())->get();

        foreach ($enroles as $key => $enrole) {

            $enrole->update([
                'status' => 'approve',
            ]);
        }

        toast('Your Course Enable Successfully...', 'success');
        return redirect()->route('admin.dashboard');
    }



    public function courseCopy()
    {
        $course =  Course::with(['courseDetails', 'teachers', 'liveVideos', 'chapters.videos', 'exams', 'chapters', 'pdfs'])->findOrFail(courseId());

        //Duplicate Course
        if ($course) {
            $duplicateCourse = $course->replicate();
            $duplicateCourse->image = null;
            $duplicateCourse->is_copy = $duplicateCourse->is_copy + 1;
            $duplicateCourse->status = 'pending';
            $duplicateCourse->view_count = 0;
            $duplicateCourse->save();
        }
        //Duplicate Course Details
        if ($course->courseDetails) {
            $duplicateCourseDetails = $course->courseDetails->replicate();
            $duplicateCourseDetails->image = null;
            $duplicateCourseDetails->course_id = $duplicateCourse->id;
            $duplicateCourseDetails->save();
        }
        //Course Fetures
        $courseFetures = CourseFeture::where('course_id', courseId())->get();
        if ($courseFetures) {
            foreach ($courseFetures as $feture) {
                $duplicateCourseFetures = $feture->replicate();
                $duplicateCourseFetures->course_id = $duplicateCourse->id;
                $duplicateCourseFetures->save();
            }
        }

        //Duplicate Teachers
        if ($course->teachers) {
            foreach ($course->teachers as $teacher) {
                $duplicateCourse->teachers()->attach($teacher->id);
            }
        }
        //Duplicate Live Video
        if ($course->liveVideos) {
            foreach ($course->liveVideos as $video) {
                $duplicateLiveVideo = $video->replicate();
                $duplicateLiveVideo->course_id = $duplicateCourse->id;
                $duplicateLiveVideo->save();
            }
        }

        //Duplicate Chapters
        if ($course->chapters) {


            foreach ($course->chapters as $chapter) {
                $duplicateChapter = $chapter->replicate();
                $duplicateChapter->course_id = $duplicateCourse->id;
                $duplicateChapter->save();

                //Duplicate Chapter Videos
                foreach ($chapter->videos as $video) {
                    $duplicateVideo = $video->replicate();
                    $duplicateVideo->course_id = $duplicateCourse->id;
                    $duplicateVideo->course_chapter_id = $duplicateChapter->id;
                    $duplicateVideo->save();
                }
            }
        }


        if ($course->exams) {

            // Duplicate Chapter Exams
            foreach ($course->exams as $exam) {
                $duplicateExam = $exam->replicate();
                $duplicateExam->course_id = $duplicateCourse->id;
                $duplicateExam->course_chapter_id = $duplicateChapter->id;
                $duplicateExam->save();
            }
        }


        //Duplicate PDF
        if ($course->pdfs) {
            foreach ($course->pdfs as $pdf) {
                $duplicatePdf = $pdf->replicate();
                $duplicatePdf->course_id = $duplicateCourse->id;
                $duplicatePdf->save();
            }
        }
        toast("Course Copy Successfully", 'success');
        return redirect()->back();

        //        DB::beginTransaction();
        //
        //        try {
        //            if ($course){
        //                $copy_course = Course::create([
        //                    'user_id'=>Auth::id(),
        //                    'category_id'=>$course->category_id,
        //                    'title'=>$course->title,
        //                    'slug'=>Str::slug($course->title),
        //                    'image'=>$course->image ?? defaultImage(),
        //                    'regular_course_fee'=>$course->regular_course_fee,
        //                    'discount_fee'=>$course->discount_fee ?? 0 ,
        //                    'full_course_fee'=>($course->regular_course_fee) - ($course->discount_fee),
        //                    'is_copy'=>true,
        //                    'status'=>'pending',
        //                ]);
        //
        //                if ($course->pdfs){
        //                    foreach ($course->pdfs as $pdf){
        //                        Pdf::create(    [
        //                            'user_id'=>Auth::id(),
        //                            'course_id'=>$copy_course->id,
        //                            'type' =>$pdf->type,
        //                            'title'=>$pdf->title,
        //                            'serial'=>$pdf->serial,
        //                            'pdf'=>$pdf->pdf,
        //                        ]);
        //                    }
        //                }
        //            }
        //
        //            if ($course->courseDetails){
        //                $copy_course_details = CourseDetails::create([
        //                    'user_id'=>Auth::id(),
        //                    'course_id'=>$copy_course->id,
        //                    'image'=>$course->courseDetails->image ?? defaultImage(),
        //                    'total_course_students'=>$course->courseDetails->total_course_students,
        //                    'recorded_class_video'=>$course->courseDetails->recorded_class_video,
        //                    'live_classes'=>$course->courseDetails->live_classes,
        //                    'live_class_time'=>$course->courseDetails->live_class_time,
        //                    'total_class_hours'=>$course->courseDetails->total_class_hours,
        //                    'mcq_exams'=>$course->courseDetails->mcq_exams,
        //                    'weekly_exams'=>$course->courseDetails->weekly_exams,
        //                    'paper_final_exams'=>$course->courseDetails->paper_final_exams,
        //                    'class_recorded'=>$course->courseDetails->class_recorded,
        //                    'live_class_method'=>$course->courseDetails->live_class_method,
        //                    'course_buy_video'=>$course->courseDetails->course_buy_video,
        //                    'course_description'=>$course->courseDetails->course_description,
        //                    'teachers'=>$course->courseDetails->teachers,
        //                    'fb_private_discussion_group'=>$course->courseDetails->fb_private_discussion_group,
        //                    'course_introduction_video'=>$course->courseDetails->course_introduction_video,
        //                    'enrollment_validity'=>$course->courseDetails->enrollment_validity,
        //                    'video_view_permit'=>$course->courseDetails->video_view_permit,
        //                ]);
        //            }
        //
        //            if ($course->chapters){
        //                foreach ($course->chapters as $chapter){
        //                    $copy_course_chapter = CourseChapter::create([
        //                        'user_id'=>Auth::id(),
        //                        'course_id'=>$copy_course->id,
        //                        'name'=>$chapter->name,
        //                        'slug'=>Str::slug($chapter->name),
        //                        'serial'=>$chapter->serial,
        //                        'is_free'=>$chapter->is_free
        //                    ]);
        //
        //                    if ($chapter->videos){
        //                        foreach ($chapter->videos as $video ){
        //                            Video::create([
        //                                'user_id'=>Auth::id(),
        //                                'course_id'=>$copy_course->id,
        //                                'course_chapter_id'=>$copy_course_chapter->id,
        //                                'serial'=>$video->serial,
        //                                'duration'=>$video->duration,
        //                                'title'=>$video->title,
        //                                'slug'=>Str::slug($video->title),
        //                                'link'=>$video->link,
        //                                'is_free'=>$video->is_free,
        //                            ]);
        //                        }
        //                    }
        //
        //                    if ($chapter->exams){
        //                        foreach ($chapter->exams as $exam ){
        //                            ChapterExam::create([
        //                                'user_id'=>Auth::id(),
        //                                'course_id'=>$copy_course->id,
        //                                'course_chapter_id'=>$copy_course_chapter->id,
        //                                'title'=>$exam->title,
        //                                'slug'=>Str::slug($exam->title),
        //                                'exam_link'=>$exam->exam_link,
        //                                'is_free'=>$exam->is_free,
        //                                'serial'=>$exam->serial,
        //                            ]);
        //                        }
        //                    }
        //                }
        //            }
        //
        //            DB::commit();
        //
        //            toast('Course Copy Success....','success');
        //            return redirect()->route('admin.dashboard');
        //
        //        }catch (\Exception $e){
        //            DB::rollBack();
        //            toast("Something went wrong . Course copy failed.....!!!",'error');
        //            return redirect()->back();
        //        }
    }

      public function courseDeleteSoft(){
        $course = Course::where('id',courseId())->first();
        $course->is_delete = 1;
        $course->save();
        toast("Course Delete Success", 'success');
        redirect()->back();

        toast('Course Deleted Successfully.........', 'success');
        return redirect()->route('admin.dashboard');
      }

      public function recycleRestore(){
        $course = Course::where('id',courseId())->first();
        $course->is_delete = null;
        $course->save();
        toast("Course Delete Success", 'success');
        redirect()->back();
        toast('Course Restore Successfully.........', 'success');
        return redirect()->route('admin.dashboard');
      }

    public function courseDelete()
    {
        dd('vvv');
        $course = Course::findOrFail(courseId());

        // dd($course->id);
        $course_details = CourseDetails::where('course_id', $course->id)->first();
        $chapters = CourseChapter::where('course_id', $course->id)->get();
        $videos = Video::where('course_id', $course->id)->get();
        $pdfs = Pdf::where('course_id', $course->id)->get();
        $posts = Post::where('course_id', $course->id)->get();
        $complains = Complain::where('course_id', $course->id)->get();
        $comments = Comment::where('course_id', $course->id)->get();
        $enroles = Enrole::where('course_id', $course->id)->get();
        $fb_access_code = FBGroupAccessCode::where('course_id', courseId())->get();

        $studentExams = StudentExam::where('course_id',courseId())->get();
        
        $userSelects = User::where('selected_course_id',courseId())->get();

        if($userSelects){
            foreach ($userSelects as $userSelect) {
                $userSelect->selected_course_id = null;
                $userSelect->save();
            }
        }

        if ($course_details != null) {

            if ($course_details->image) {
                deleteImage($course_details->image);
            }
            $course_details->delete();
        }
        $courseFetures = CourseFeture::where('course_id', courseId())->get();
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
                if ($complain->image) {
                    $imagePathComplainReply = public_path('img/' . $complain->image);
                    if (file_exists($imagePathComplainReply)) {
                        unlink($imagePathComplainReply);
                    }
                    // deleteImage($complain->image);
                }
                $complain->delete();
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

        if ($comments) {
            foreach ($comments  as $comment) {
                if ($comment->image) {
                    $imagePathReply = public_path('img/' . $comment->image);
                    if (file_exists($imagePathReply)) {
                        unlink($imagePathReply);
                    }
                    // deleteImage($comment->image);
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

        if ($course->image) {
            deleteImage($course->image);
        }

        if ($course->social_image) {
            deleteImage($course->social_image);
        }

        // dd($course->teachers());
        if ($course->teachers()) {
            $course->teachers()->detach();
        }
        
        // dd($course);

        if($course){
            $course->delete();
        }

        toast("Course Delete Success", 'success');
        redirect()->back();

        toast('Course Deleted Successfully.........', 'success');
        return redirect()->route('admin.dashboard');
    }


    public function courseCourseselect($id){
        $changeCourse = User::where('id',Auth::user()->id)->first();
        $changeCourse->selected_course_id = $id;
        $changeCourse->save();
        toast("Course Select Success", 'success');
        return  redirect()->back();
    }
}
