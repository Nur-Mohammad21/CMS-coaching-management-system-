<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Complain;
use App\Models\Course;
use App\Models\Notification;
use App\Repositories\StudentComplainRepository;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class ComplainController extends Controller
{
    /**
     * Display a listing of the resource.
     */

     private $repository;
    public function __construct(StudentComplainRepository $repository)
    {
        $this->repository = $repository;
    }
    public function index(Request $request)
    {
        $title = "Complain Box";
          
        $notificationId = $request->query('notificationId'); 
        if($notificationId){
          $getNotification =  Notification::where('id',$notificationId)->first();
          $getNotification->read_at = Carbon::now();
          $getNotification->save();
        }
        //$course = Course::findOrFail(stdCourseId());
        // $complains = Complain::with(['comments'])->where('user_id',auth()->id())->where('course_id',stdCourseId())->latest()->paginate(30);
        $complains = Complain::with(['user', 'comments'])->where('user_id', auth()->id())->where('is_delete', 0)->where('course_id', stdCourseId())->latest()->paginate(30);


        return view('frontend.v2.pages.student.complain.index', compact('title', 'complains'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = "Complain Box";
        //$course = Course::findOrFail(stdCourseId());
        //return view('backend.student.pages.complain.create',compact('title','course'));
        return view('frontend.v2.pages.student.complain.create', compact('title'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $this->validate($request, [
            'message' => 'max:10000',
        ]);
        if ($request->hasFile('image')) {
            // Store the uploaded image
            $image = $request->image;
            $manager = new ImageManager(new Driver());
            $nameGen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            $img = $manager->read($image);
            $img = $img->resize(null, null);
            $img->toJpeg(20)->save(base_path('public/img/' . $nameGen));
        }

        Complain::create([
            'user_id' => auth()->id(),
            'course_id' => stdCourseId(),
            'type' => $request->input('type'),
            'slug' => Str::slug($request->input('type')),
            'message' => $request->input('message'),
            'image' => isset($nameGen) ? $nameGen : NULL,
        ]);

        $comments = null;
        $comments = Complain::with(['user', 'comments'])->where('user_id', auth()->id())->where('is_delete', 0)->where('course_id', stdCourseId())->latest()->paginate(30);

        $data = $this->repository->studentComplain($comments);

        return response()->json($data);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $title = "Show Complain Details";
        $course = Course::findOrFail(stdCourseId());
        $complain = Complain::findOrFail($id);
        return view('backend.student.pages.complain.show', compact('title', 'course', 'complain'));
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
        $complain = Complain::findOrFail($id);
        $complain->delete();
        toast('Complain Deleted Success...:)', 'success');
        return redirect()->route('student.complain.index');
    }

    public function commentDelete($id)
    {


        $deleteComplain =  Complain::findOrFail($id);

        if ($deleteComplain->image) {
            //  unlink($deleteComplain->image);
            unlink(base_path('public/img/' . $deleteComplain->image));
        }
        $deleteComplain->delete();
        //    dd($deleteComplain);
        toast('Complain Deleted Success...:)', 'success');
        return redirect()->back();
    }

    public function complainRead($id)
    {
          
        $showNotification = Notification::where('id', $id)->first();
        $showNotification->read_at = Carbon::now();
        $showNotification->save();

        $title = "Complain Box";
        //$course = Course::findOrFail(stdCourseId());
        $complains = Complain::with(['comments'])->where('user_id', auth()->id())->where('course_id', stdCourseId())->latest()->paginate(30);

        // dd($complains);
        //return view('backend.student.pages.complain.index',compact('title','course','complains'));
        return view('frontend.v2.pages.student.complain.index', compact('title', 'complains'));
    }


    public function videoNotificationRead($id)
    {
        

        $showNotification = Notification::where('id', $id)->first();
        $showNotification->read_at = Carbon::now();
        $showNotification->save();

        $title = "Complain Box";
        //$course = Course::findOrFail(stdCourseId());
        $complains = Complain::with(['comments'])->where('user_id', auth()->id())->where('course_id', stdCourseId())->latest()->paginate(30);

        return view('frontend.v2.pages.student.class-comment-notification.video_notification',compact('title','complains'));
        // dd($complains);
        //return view('backend.student.pages.complain.index',compact('title','course','complains'));
        // return view('frontend.v2.pages.student.complain.index', compact('title', 'complains'));
    }


    public function complainCommentRefresh(Request $request)
    {


     
        $title = "Video By All Chapters";

        $comments = null;
        $comments = Complain::with(['user', 'comments'])->where('user_id', auth()->id())->where('is_delete', 0)->where('course_id', stdCourseId())->latest()->paginate(30);


        $data = $this->repository->studentComplain($comments);

        return response()->json($data);
       
    }

    public function complainCommentDelete($complainId, $videoId)
    {


        $comment = Complain::findOrFail($complainId);

        $subCommentChecks = Comment::where('commentable_id', $comment->id)->get();

        if ($subCommentChecks) {
            foreach ($subCommentChecks as $key => $subCommentCheck) {

                $chieldCommentChecks = Comment::where('comment_id', $subCommentCheck->id)->get();

                if ($chieldCommentChecks) {

                    foreach ($chieldCommentChecks as $key => $chieldCommentCheck) {

                        if (isset($chieldCommentChecks) && isset($chieldCommentChecks->image)) {

                            $imagePathReply = public_path('img/' . $chieldCommentChecks->image);

                            if (file_exists($imagePathReply)) {

                                unlink($imagePathReply);
                            }
                        }
                        $chieldCommentCheck->delete();
                    }
                }

                if (isset($subCommentCheck) && isset($subCommentCheck->image)) {

                    $imagePathReplyData = public_path('img/' . $subCommentCheck->image);
                    if (file_exists($imagePathReplyData)) {
                        unlink($imagePathReplyData);
                    }
                }
                $subCommentCheck->delete();
            }
        }

        if (isset($comment) && isset($comment->image)) {

            $imagePath = public_path('img/' . $comment->image);
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }
        $comment->delete();

        $comments = null;
        $comments = Complain::with(['user', 'comments'])->where('is_delete', 0)->where('user_id', auth()->id())->where('course_id', stdCourseId())->latest()->paginate(30);

        $data = $this->repository->studentComplain($comments);

        return response()->json($data);
    }



    public function commentsCommentDelete($complainId, $videoId)
    {

        $comment = Comment::findOrFail($complainId);

        $subCommentChecks = Comment::where('commentable_id', $comment->id)->get();

        if ($subCommentChecks) {
            foreach ($subCommentChecks as $key => $subCommentCheck) {

                $chieldCommentChecks = Comment::where('comment_id', $subCommentCheck->id)->get();

                if ($chieldCommentChecks) {

                    foreach ($chieldCommentChecks as $key => $chieldCommentCheck) {

                        if (isset($chieldCommentChecks) && isset($chieldCommentChecks->image)) {

                            $imagePathReply = public_path('img/' . $chieldCommentChecks->image);

                            if (file_exists($imagePathReply)) {

                                unlink($imagePathReply);
                            }
                        }
                        $chieldCommentCheck->delete();
                    }
                }

                if (isset($subCommentCheck) && isset($subCommentCheck->image)) {

                    $imagePathReplyData = public_path('img/' . $subCommentCheck->image);
                    if (file_exists($imagePathReplyData)) {
                        unlink($imagePathReplyData);
                    }
                }
                $subCommentCheck->delete();
            }
        }

        if (isset($comment) && isset($comment->image)) {
            $imagePath = public_path('img/' . $comment->image);
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }
        $comment->delete();
        $comments = null;
        $comments = Complain::with(['user', 'comments'])->where('is_delete', 0)->where('user_id', auth()->id())->where('course_id', stdCourseId())->latest()->paginate(30);
        $data = $this->repository->studentComplain($comments);
        return response()->json($data);
    }
}
