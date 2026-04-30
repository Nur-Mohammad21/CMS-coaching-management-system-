<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Complain;
use App\Models\Course;
use App\Models\Contact;
use App\Models\User;
use App\Models\UserCourse;
use App\Models\Video;
use App\Notifications\ComplainNotification;
use App\Notifications\StudentNotification;
use App\Repositories\StudentComplainRepository;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
            'course_id'=>courseId(),
            'commentable_id'=>$request->input('commentable_id'),
            'commentable_type'=>'App\\Models\\Post',
            'message'=>$request->input('message'),
            'image'=>uploadImage($request),
        ]);

        toast('Comment Successful','success');
        return redirect()->back();
    }

    public function postCommentReplayStore(Request $request)
    {
        Comment::create([
            'user_id' => Auth::id(),
            'course_id'=>courseId(),
            'comment_id'=>$request->input('commentId'),
            'commentable_id'=>$request->input('commentable_id'),
            'commentable_type'=>'App\\Models\\Post',
            'is_replay'=>true,
            'message'=>$request->input('message'),
            'image'=>uploadImage($request),
        ]);
        toast('Comment Successful','success');
        return redirect()->back();
    }

    public function allComments()
    {
        $title = "Comments";
        // $courses = Course::with(['videos.adminSeeComments'])->get(['id','title']);
        if(Auth::user()->permission_course_id != null){

            $seleceCourseId = json_decode(Auth::user()->permission_course_id);
        }
        
        $authUser = Auth::user();
        if ($authUser->type == 'super_admin') {
            $courses = Course::with(['videos.adminSeeComments'])->where('status','published')->get(['id','title']);
        } {
            if(Auth::user()->permission_course_id != null){
      
              $courses = Course::whereIn('id',$seleceCourseId)->where('status','published')->orWhere('status','pending')->with(['category:id,name','videos','chapters','exams','comments'])->latest()->orderBy('id','DESC')->get();
           
      }
      }

        return view('backend.admin.pages.video_comment.all_comments',compact('title','courses'));
    }

    public function videoCommentStore(Request $request)
    {
        Comment::create([
            'user_id' => Auth::id(),
            'course_id'=>courseId(),
            'commentable_id'=>$request->input('commentable_id'),
            'commentable_type'=>'App\\Models\\Video',
            'message'=>$request->input('message'),
            'image'=>uploadImage($request),
        ]);

        toast('Comment Successful','success');
        return redirect()->back();
    }

    public function videoReplyStore(Request $request)
    {
        Comment::create([
            'user_id' => Auth::id(),
            'course_id'=>courseId(),
            'comment_id'=>$request->input('commentId'),
            'commentable_id'=>$request->input('commentable_id'),
            'commentable_type'=>'App\\Models\\Video',
            'is_replay'=>true,
            'message'=>$request->input('message'),
            'image'=>uploadImage($request),
        ]);
        toast('Comment Successful','success');
        return redirect()->back();
    }

    public function singleVideoComment($id)
    {
        $title = "Comment";
        // $courses = Course::with(['videos.adminSeeComments'])->get(['id','title']);
        if(Auth::user()->permission_course_id != null){

            $seleceCourseId = json_decode(Auth::user()->permission_course_id);
        }
             
        if (Auth::user()->type == 'super_admin') {
            $courses = Course::where('status','published')->orWhere('status','pending')->with(['category:id,name','videos','chapters','exams','comments'])->latest()->orderBy('id','DESC')->get();
        }else {
              if(Auth::user()->permission_course_id != null){
        
                $courses = Course::whereIn('id',$seleceCourseId)->where('status','published')->orWhere('status','pending')->with(['category:id,name','videos','chapters','exams','comments'])->latest()->orderBy('id','DESC')->get();     
        }
        }

        $playVideo = Video::with(['adminSeeComments.adminSeeReplay'])->findOrFail($id);
        return view('backend.admin.pages.video_comment.all_comments',compact('title','courses','playVideo'));
    }

    public function videoCommentDelete($id)
    {
        Comment::findOrFail($id)->delete();

        toast('Comment Deleted','success');
        return back();
    }

    public function removeAllComment($id)
    {
        $video =  Video::with(['adminSeeComments.adminSeeReplay'])->findOrFail($id);
        foreach ($video->adminSeeComments as $comment){
            $comment->is_active = 0;
            $comment->save();
        }

        toast('Comment Remove Success','success');
        return back();
    }

    //Complain Comments
    public function complainCommentStore(Request $request)
    {
        Comment::create([
            'user_id' => Auth::id(),
            'course_id'=>courseId(),
            'commentable_id'=>$request->input('commentable_id'),
            'commentable_type'=>'App\\Models\\Complain',
            'message'=>$request->input('message'),
            'image'=>uploadImage($request),
        ]);

        toast('Comment Success','success');
        return back();
    }

    public function complainReplayStore(Request $request)
    {     
        // dd(uploadImage($request));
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


        $commemt = Comment::create([
            'user_id' => Auth::id(),
            'course_id'=>courseId(),
            'comment_id'=>$request->input('commentId'),
            'commentable_id'=>$request->input('commentable_id'),
            'commentable_type'=>'App\\Models\\Complain',
            'is_replay'=>true,
            'message'=>$request->input('message'),
            'image' => isset($nameGen) ? $nameGen : NULL,
        ]);


        $userCommentId = $commemt->user_id;

        $complain = Complain::where('id', $request->isRead)->first();

        $message = $request->input('message');
        if($request->input('userComment')){
            $user = User::findOrFail($request->input('userComment'));
            if($user){
                $user->notify(new ComplainNotification($message,$commemt->id,$complain->id,$userCommentId));
            }
        }

        $comments = null;
        // $comments = Complain::with(['user', 'comments'])->where('is_delete', 0)->where('course_id', courseId())->latest()->paginate(30);

        //  $comments = Complain::with(['user', 'comments'])->where('is_delete', 0)->where('course_id', courseId())->where('id',$request->id)->latest()->paginate(30);
         $comments = Complain::with(['user', 'comments'])->orderBy('id', 'DESC')->where('is_delete', 0)->where('id', $request->id)->latest()->paginate(30);

         $data = $this->repository->adminComplain($comments);
               
         return response()->json($data);
       
    }

    public function replyStudentMessage(Request $request){
        $contactStatus = Contact::where('id',$request->replyStudentMessage)->first();
        $contactStatus->status = 'success';
        $contactStatus->save();
    }

    


    public function videoCommentLoadVideo(Request $request)
    {
        $data = '';
         $playVideo = Video::where('id', $request->videoId)->first();
      
             $data .= '<media-player
                title="Sprite Fight" src="youtube/'. $playVideo->link .'" playsinline webkit-playsinline disableFullscreen><media-provider  playsInline>
                    <media-youtube-layout playsinline modestbranding="1" rel="0">
                    </media-youtube-layout>
                </media-provider>
                <media-plyr-layout thumbnails=""></media-plyr-layout>
               </media-player>';

        return response()->json($data);
    }

}
