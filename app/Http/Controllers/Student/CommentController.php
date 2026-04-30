<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Complain;
use App\Models\Course;
use App\Models\User;
use App\Models\UserCourse;
use App\Models\Video;
use App\Notifications\ComplainNotification;
use App\Repositories\StudentComplainRepository;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class CommentController extends Controller
{

    private $repository;
    public function __construct(StudentComplainRepository $repository)
    {
        $this->repository = $repository;
    }
    public function postCommentStore(Request $request)
    {
        Comment::create([
            'user_id' => Auth::id(),
            'course_id' => courseId(),
            'commentable_id' => $request->input('commentable_id'),
            'commentable_type' => 'App\\Models\\Post',
            'message' => $request->input('message'),
            'image' => uploadImage($request),
        ]);

        toast('Comment Successful', 'success');
        return redirect()->back();
    }

    public function postCommentReplayStore(Request $request)
    {
        Comment::create([
            'user_id' => Auth::id(),
            'course_id' => courseId(),
            'comment_id' => $request->input('commentId'),
            'commentable_id' => $request->input('commentable_id'),
            'commentable_type' => 'App\\Models\\Post',
            'is_replay' => true,
            'message' => $request->input('message'),
            'image' => uploadImage($request),
        ]);
        toast('Comment Successful', 'success');
        return redirect()->back();
    }

    public function allComments()
    {
        $title = "Comments";
        // $courses = Course::with(['videos.adminSeeComments'])->get(['id','title']);
        $authUser = Auth::user();
        if ($authUser->type == 'super_admin') {
            $courses = Course::with(['videos.adminSeeComments'])->where('status', 'published')->get(['id', 'title']);
        } else {
            $courseIds = UserCourse::where('user_id', $authUser->id)->pluck('course_id');
            $courses   = Course::with(['videos.adminSeeComments'])->whereIn('id', $courseIds)->where('status', 'published')->get(['id', 'title']);
        }

        return view('backend.admin.pages.video_comment.all_comments', compact('title', 'courses'));
    }

    public function videoCommentStore(Request $request)
    {
        Comment::create([
            'user_id' => Auth::id(),
            'course_id' => courseId(),
            'commentable_id' => $request->input('commentable_id'),
            'commentable_type' => 'App\\Models\\Video',
            'message' => $request->input('message'),
            'image' => uploadImage($request),
        ]);

        toast('Comment Successful', 'success');
        return redirect()->back();
    }

    public function videoReplyStore(Request $request)
    {
        Comment::create([
            'user_id' => Auth::id(),
            'course_id' => courseId(),
            'comment_id' => $request->input('commentId'),
            'commentable_id' => $request->input('commentable_id'),
            'commentable_type' => 'App\\Models\\Video',
            'is_replay' => true,
            'message' => $request->input('message'),
            'image' => uploadImage($request),
        ]);
        toast('Comment Successful', 'success');
        return redirect()->back();
    }

    public function singleVideoComment($id)
    {
        $title = "Comment";
        $courses = Course::with(['videos.adminSeeComments'])->get(['id', 'title']);
        $playVideo = Video::with(['adminSeeComments.adminSeeReplay'])->findOrFail($id);
        return view('backend.admin.pages.video_comment.all_comments', compact('title', 'courses', 'playVideo'));
    }

    public function videoCommentDelete($id)
    {
        Comment::findOrFail($id)->delete();

        toast('Comment Deleted', 'success');
        return back();
    }

    public function removeAllComment($id)
    {
        $video =  Video::with(['adminSeeComments.adminSeeReplay'])->findOrFail($id);
        foreach ($video->adminSeeComments as $comment) {
            $comment->is_active = 0;
            $comment->save();
        }

        toast('Comment Remove Success', 'success');
        return back();
    }

    //Complain Comments
    public function complainCommentStore(Request $request)
    {
        Comment::create([
            'user_id' => Auth::id(),
            'course_id' => courseId(),
            'commentable_id' => $request->input('commentable_id'),
            'commentable_type' => 'App\\Models\\Complain',
            'message' => $request->input('message'),
            'image' => uploadImage($request),
        ]);

        toast('Comment Success', 'success');
        return back();
    }

    public function complainReplayStore(Request $request)
    {     
        // dd($request->all());
        if ($request->hasFile('image')) {
            // Store the uploaded image
            $image = $request->image;
            $manager = new ImageManager(new Driver());
            $nameGen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            $img = $manager->read($image);
            $img = $img->resize(null, null);
            $img->toJpeg(20)->save(base_path('public/img/' . $nameGen));
        }

      $commemt =  Comment::create([
            'user_id' => Auth::id(),
            'course_id' => courseId(),
            'comment_id' => $request->input('commentId'),
            'commentable_id' => $request->input('commentable_id'),
            'commentable_type' => 'App\\Models\\Complain',
            'is_replay' => true,
            'message' => $request->input('message'),
            'image' => isset($nameGen) ? $nameGen : NULL,
        ]);
        $userCommentId = $commemt->user_id;

        $complain = Complain::where('id', $request->isRead)->first();

        if ($complain) {
            $complain->is_read = 0;
            $complain->updated_at = Carbon::now();
            $complain->save();
        }
  
        $message = $request->input('message');
        if($request->input('userComment')){
            $user = User::findOrFail($request->input('userComment'));
            if($user){
                $user->notify(new ComplainNotification($message,$commemt->id,$complain->id,$userCommentId));
            }
        }

        
        $comments = null;
        $comments = Complain::with(['user', 'comments'])->where('is_delete', 0)->where('user_id', auth()->id())->where('course_id', stdCourseId())->latest()->paginate(30);
     
        $data = $this->repository->studentComplain($comments);
        return response()->json($data);
    }


    public function complainReplayEdit(Request $request)
    {

        $editConnemts = Comment::where('id', $request->formId)->first();

        $data = '  <a href="" class="float-end" id="replyFromc"> <i class="bi bi-backspace-reverse-fill" ></i> </a> <form id="complaint-on-reply"
            action="' . route('student.complain-replay-update') . '"
            method="post" enctype="multipart/form-data">
            ' . csrf_field() . '
            <div class="">
                <textarea name="message" class="form-control " id="">' . $editConnemts->message . '</textarea>
                 
            </div>
            <div class="my-2">
                <label for="imageReply">
                    <div id="imageContainerComplainReply"
                        style="width: 100px; height: auto;">

                    </div>
                    <i class="mdi mdi-image mdi-24px"></i>
                    <input type="file" id="imageReply" name="image"
                        class="hidden sr-only imageInputComplainReply"
                        hidden>
                </label>
                <input type="hidden" id="commentId" name="commentId"
                    value="' . $editConnemts->id . '">
                <input type="hidden" name="commentable_id"
                    value="">
                <button type="submit"
                    class="btn btn-primary btn-sm float-end">Save</button>
            </div>

            <div style="text-align: right !important;">
                <img id="loading-on-reply"
                    src="' . asset('img/VAyR.gif') . '" alt=""
                    style="height: 40px; width: 40px; display: none;">
            </div>
        </form>';

        return response()->json($data);
    }


    public function complainReplayUpdate(Request $request)
    {


        if ($request->hasFile('image')) {
            // Store the uploaded image
            $image = $request->image;
            $manager = new ImageManager(new Driver());
            $nameGen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            $img = $manager->read($image);
            $img = $img->resize(null, null);
            $img->toJpeg(20)->save(base_path('public/img/' . $nameGen));
        }

        $updateComments = Complain::where('id', $request->commentId)->first();
        $updateComments->message = $request->message;
        if ($request->hasFile('image')) {
            if ($updateComments->image) {
                unlink('img/' . $updateComments->image);
            }
            $updateComments->image = isset($nameGen) ? $nameGen : NULL;
        }
        $updateComments->save();
        $comments = null;
        $comments = Complain::with(['user', 'comments'])->where('is_delete', 0)->where('course_id', stdCourseId())->where('user_id', auth()->id())->latest()->paginate(30);
      
        $data = $this->repository->studentComplain($comments);

        return response()->json($data);
    }


    public function commentReplayUpdate(Request $request)
    {
        if ($request->hasFile('image')) {
            // Store the uploaded image
            $image = $request->image;
            $manager = new ImageManager(new Driver());
            $nameGen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            $img = $manager->read($image);
            $img = $img->resize(null, null);
            $img->toJpeg(20)->save(base_path('public/img/' . $nameGen));
        }

        $updateComments = Comment::where('id', $request->commentId)->first();

        if ($request->message) {

            $updateComments->message = $request->message;
        }

        if ($request->hasFile('image')) {

            if ($updateComments->image) {
                unlink('img/' . $updateComments->image);
            }
            $updateComments->image = isset($nameGen) ? $nameGen : NULL;
        }

        $updateComments->save();

        $comments = null;
        $comments = Complain::with(['user', 'comments'])->where('is_delete', 0)->where('course_id', stdCourseId())->where('user_id', auth()->id())->latest()->paginate(30);
        $data = $this->repository->studentComplain($comments);
        return response()->json($data);
    }
}
