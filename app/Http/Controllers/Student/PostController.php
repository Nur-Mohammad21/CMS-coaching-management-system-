<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Complain;
use App\Models\Enrole;
use App\Models\LikeCount;
use App\Models\Notification;
use App\Models\Post;
use App\Models\PostImage;
use App\Models\PostShare;
use App\Models\User;
use App\Models\UserFollow;
use App\Notifications\LikeNotification;
use App\Notifications\PostNotification;
use App\Notifications\ShareNotification;
use Carbon\Carbon;
use App\Repositories\StudentPostRepository;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Facades\Image;
use Intervention\Image\ImageManager;
use HTMLPurifier;
use HTMLPurifier_Config;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    private $repository;
    public function __construct(StudentPostRepository $repository)
    {
        $this->repository = $repository;
    }
    public function index($notification = null)
    {    
         
        $title = "All Post";
        $comments = Comment::whereNull('comment_id')
            ->orderBy('id', 'DESC')
            ->where('commentable_type', 'App\Models\Post')
            ->with('postImage', 'replayComments.replayComments')
            ->get();
        $user = User::where('id', Auth::id())->first();

        // $complains = Post::with(['user','comments'])->latest()->paginate(50);
        //return view('backend.student.pages.post.news_feed',compact('posts'));
        //return view('frontend.v2.pages.student.post.newsfeed',compact('title','posts'));
        // $complains = Complain::with(['user','comments'])->where('is_delete', 0)->where('course_id',stdCourseId())->latest()->paginate(30);

        return view('frontend.v2.pages.student.post.newsfeed_new', compact('title', 'comments', 'user'));
    }


    public function about($id)
    {
        $title = "All Post";
        $comments = Comment::whereNull('comment_id')
            ->where('user_id', $id)
            ->orderBy('id', 'DESC')
            ->where('commentable_type', 'App\Models\Post')
            ->with('postImage', 'replayComments.replayComments')
            ->get();
        $enroles = Enrole::with('course')->where('user_id', $id)->get();

        // dd($enroles);

        $user = User::with('follow', 'myFollow')->where('id', $id)->first();

        return view('frontend.v2.pages.student.post.newsfeed_about', compact('user', 'title', 'comments', 'enroles'));
    }
    public function myPost()
    {
        $title = "My Post";
        $posts = Post::where('user_id', auth()->id())->paginate(50);
        return view('frontend.v2.pages.student.post.my_post', compact('title', 'posts'));
    }

    public function todayPost()
    {
        $title = "Today Post";
        $posts = Post::whereDate('created_at', Carbon::today())->paginate(50);
        return view('frontend.v2.pages.student.post.today_post', compact('title', 'posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //return view('backend.student.pages.post.create');
        $title = "Create Post";

        return view('frontend.v2.pages.student.post.create', compact('title'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $mainUserId = $request->mainCommentUser;
        $config = HTMLPurifier_Config::createDefault();
        $purifier = new HTMLPurifier($config);
        $sanitizedContent = $purifier->purify($request->input('message'));

        $comment =  Comment::create([
            'user_id' => Auth::id(),
            'course_id' => courseId(),
            'comment_id' => $request->input('commentId'),
            'commentable_type' => 'App\\Models\\Post',
            'is_replay' => true,
            'message' =>  $sanitizedContent ?  $sanitizedContent : null
        ]);

        $images = $request->file('image');
        if ($images && count($images) > 0) {
            foreach ($images as $key => $image) {
                $nameGen = hexdec(uniqid()) . random_int(100000000, 999999999) . '.' . $image->getClientOriginalExtension();
                $image->move(base_path('public/img'), $nameGen);

                PostImage::create([
                    'comment_id' => $comment->id,
                    'image' => isset($nameGen) ? $nameGen : NULL,
                ]);
            }
        }

        $title = "All Post";
        $comments = Comment::whereNull('comment_id')
            ->orderBy('id', 'DESC')
            ->where('is_share', 0)
            ->where('commentable_type', 'App\Models\Post')
            ->with('postImage', 'like', 'replayComments.replayComments')
            ->get();

        $userComment = Comment::where('id', $request->commentable_id)->first();
        if (isset($userComment)) {
            $commentId = $userComment->id;
            $user = $userComment->user_id;
            if ($userComment) {
                $user = User::findOrFail($userComment->user_id);
                $userCommentId = Auth::user()->id;
                if ($user) {
                    $user->notify(new PostNotification($userCommentId, $commentId,$mainUserId));
                    // $mainUserId->notify(new PostNotification($userCommentId, $commentId));
                }
            }
        }
        $data = $this->repository->studentPost($comments);
        return response()->json($data);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $title = "Post Details";
  
        $post = Post::with(['comments' => function ($q) {
            $q->orderBy('created_at', 'DESC');
        }, 'comments.user:id,name,image', 'comments.replayComments', 'comments.replayComments.user:id,name,image', 'user'])->findOrFail($id);

        $viewKey = 'video_' . $post->id;
        if (!Session::has($viewKey)) {
            $post->increment('view_count');
        }
        Session::put($viewKey, 1);
        //return view('backend.student.pages.post.show',compact('post'));
        //return view('frontend.v2.pages.student.post.show',compact('title','post'));
        return view('frontend.v2.pages.student.post.show_new', compact('title', 'post'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, $id)
    {
        $validated = $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // optional image field
            'other_field' => 'required|string', // Example of another field
        ]);

        $editComment = Comment::findOrFail($id);
        // Update the text message
        $editComment->message = $request->input('message');
        // Handle the images
        $images = $request->image;
        // dd($images);
        if ($images && count($images) > 0) {
            // Remove the previous main image if it exists
            if ($editComment->image) {
                $oldImagePath = base_path('public/img/' . $editComment->image);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }
            $firstImage = $images[0];
            $manager = new ImageManager(new Driver());
            $nameGen = hexdec(uniqid()) . random_int(100000000, 999999999) . '.' . $images->getClientOriginalExtension();
            $img = $manager->read($firstImage);
            $img->resize(null, null);
            $img->toJpeg(20)->save(base_path('public/img/' . $nameGen));

            $editComment->image = $nameGen;
            $oldImages = PostImage::where('comment_id', $editComment->id)->get();

            foreach ($oldImages as $oldImage) {
                $oldImagePath = base_path('public/img/' . $oldImage->image);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }
            PostImage::where('comment_id', $editComment->id)->delete();
            for ($i = 1; $i < count($images); $i++) {
                if ($images != null) {
                    $otherImage = $images[$i];
                    $nameGen = hexdec(uniqid()) . random_int(100000000, 999999999) . '.' . $images->getClientOriginalExtension();
                    $img = $manager->read($otherImage);
                    $img->resize(null, null);
                    $img->toJpeg(20)->save(base_path('public/img/' . $nameGen));

                    PostImage::create([
                        'comment_id' => $editComment->id,
                        'image' => $nameGen,
                    ]);
                }
            }
        } else {
            // Optionally handle the case where no new images are uploaded
            // Example: Keep existing images or remove them
        }

        // Save the updated comment
        $editComment->save();

        $title = "Edit Post";
        return redirect()->back();
        //return view('backend.student.pages.post.edit',compact('post'));
        // return view('frontend.v2.pages.student.post.edit', compact('title', 'post'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $post = Post::findOrFail($id);
        $post->update([
            'user_id' => Auth::id(),
            'description' => $request->input('description'),
            'image' => uploadImage($request, $post->image),
        ]);
        toast('Post Updated', 'success');
        return redirect()->route('student.post.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        dd($id);

        $post = Post::findOrFail($id);
        if ($post->image) {
            @unlink($post->image);
        }
        $post->delete();
        toast('Post Deleted', 'success');
        return redirect()->route('student.post.index');
    }

    public function postCommentStore(Request $request)
    {
        Comment::create([
            'user_id' => Auth::id(),
            'course_id' => stdCourseId(),
            'commentable_id' => $request->input('commentable_id'),
            'commentable_type' => 'App\\Models\\Post',
            'message' => $request->input('message'),
            'image' => $request->hasFile('image') ? $request->file('image')->store('/images', ['disk' => 'my_files']) : '',
        ]);

        return redirect()->back();
    }

    public function postReplyStore(Request $request)
    {
        //  dd($request->all());

        $image = $request->image;
        if ($image) {
            $nameGen = hexdec(uniqid()) . random_int(100000000, 999999999) . '.' . $image->getClientOriginalExtension();
            $image->move(base_path('public/img'), $nameGen);
        }
        Comment::create([
            'user_id' => Auth::id(),
            'course_id' => courseId(),
            'comment_id' => $request->input('commentId'),
            'commentable_type' => 'App\\Models\\Post',
            'is_replay' => true,
            'message' => $request->input('message'),
            'image' => isset($nameGen) ? $nameGen : null,
        ]);

        $comments = Comment::whereNull('comment_id')
            ->orderBy('id', 'DESC')
            ->where('is_share', 0)
            ->where('commentable_type', 'App\Models\Post')
            ->with('postImage', 'like', 'replayComments.replayComments')
            ->get();


        $commenOnUser = Comment::where('id',$request->commentable_id)->first();
        $commentUserId = $commenOnUser->user_id;
        $mainComment = Comment::where('id',$request->mainCommentUser)->first();
        $mainUser = User::findOrFail($mainComment->user_id);
        $mainUserId =$mainComment->id;
        $mainCommentUserId =$mainUser->id;
        $userCommentId = Auth::user()->id;

        $userComment = Comment::where('id', $request->commentable_id)->first();
             
        $commentId = $userComment->id;

        if($commentUserId == $mainCommentUserId ){
            $mainUser->notify(new PostNotification($userCommentId, $commentId,$mainUserId));
        }else{
            $mainUser->notify(new PostNotification($userCommentId, $commentId,$mainUserId));
            $commenOnUser->notify(new PostNotification($userCommentId, $commentId,$mainUserId));
        }

        $data = $this->repository->studentPost($comments);
        return response()->json($data);
    }


    public function postReplyUpdate(Request $request)
    {
        $updateComments = Comment::findOrFail($request->commentId);
        $image = $request->image;
        if ($image) {
            if ($updateComments->image) {
                $commentImage = public_path('img/' . $updateComments->image);
                if (file_exists($commentImage)) {
                    unlink($commentImage);
                }
            }
            $nameGen = hexdec(uniqid()) . random_int(100000000, 999999999) . '.' . $image->getClientOriginalExtension();
            $image->move(base_path('public/img'), $nameGen);
            $updateComments->image = isset($nameGen) ? $nameGen : null;
        }
        if ($request->message) {
            $updateComments->message = $request->message;
        }
        $updateComments->save();
        $comments = Comment::whereNull('comment_id')
            ->orderBy('id', 'DESC')
            ->where('is_share', 0)
            ->where('commentable_type', 'App\Models\Post')
            ->with('postImage', 'like', 'replayComments.replayComments')
            ->get();
        $data = $this->repository->studentPost($comments);
        return response()->json($data);
    }
    public function postReplayStore(Request $request)
    {
        Comment::create([
            'user_id' => Auth::id(),
            'course_id' => courseId(),
            'comment_id' => $request->input('commentId'),
            'commentable_id' => $request->input('commentable_id'),
            'commentable_type' => 'App\\Models\\Post',
            'is_replay' => true,
            'message' => $request->input('message'),
            'image' => $request->hasFile('image') ? $request->file('image')->store('/images', ['disk' => 'my_files']) : '',
        ]);
        toast('Replay Posted Successfully', 'success');
        return redirect()->back();
    }

    public function communityPostReady()
    {
        dd('sd fdf df');
    }

    public function postDataLike(Request $request)
    {
        // dd($request->all());

        $checUserReaction = LikeCount::where('user_id',Auth::id())->where('comment_id',$request->commentId)->first();
       
        if(isset($checUserReaction)){
            $checUserReaction->delete();
        }
       
        // dd($mainComment);
        $postLike = new LikeCount();
        $postLike->user_id  = Auth::id();
        $postLike->comment_id = $request->commentId;
        $postLike->commentable_type = 'App\Models\Post';
        $postLike->reaction_type = $request->mainReactId;
        $postLike->save();

        $mainComment = Comment::where('id',$request->mainCommentId)->first();
        $mainUserId = $mainComment->user_id;
        $comment = Comment::where('id',$request->commentId)->first();
        $commentId = $comment->id;
        $commentUserId = $comment->user_id;
        $mainUser = User::findOrFail($mainComment->user_id);
        $onCommentUser = User::findOrFail($comment->user_id);
        $userCommentId = Auth::user()->id;

        if($mainUserId == $commentUserId ){
            $mainUser->notify(new LikeNotification($userCommentId, $commentId,$mainUserId));
        }else{
            $mainUser->notify(new LikeNotification($userCommentId, $commentId,$mainUserId));
            $onCommentUser->notify(new LikeNotification($userCommentId, $commentId,$mainUserId));
        }
    }

    public function postDataDisLike(Request $request)
    {
        $postDisike = LikeCount::where('user_id', Auth::id())->where('comment_id', $request->commentId)->first();
        $postDisike->delete();
    }


    public function userProfileFollow(Request $request)
    {
        $unfollow =  UserFollow::where('user_id', $request->userFollowId)->where('follower_id', Auth::id())->first();
        if (isset($unfollow)) {
        } else {
            $follower = new UserFollow();
            $follower->user_id = $request->userFollowId;
            $follower->commentable_type = 'App\Models\UserFollow';
            $follower->follower_id = Auth::id();
            $follower->save();
        }
    }

    public function userProfileUnfollow(Request $request)
    {

        $unfollow =  UserFollow::where('user_id', $request->userFollowId)->where('follower_id', Auth::id())->first();
        if (isset($unfollow)) {
            $unfollow->delete();
        }
    }

    public function postShare(Request $request)
    {
        $user_id = User::findOrFail($request->commentId[1]);
        $commentId = $request->commentId[0];
        $userCommentId = Auth::user()->id;
        $copyComment = Comment::where('id', $commentId)->first();
        $comment =  Comment::create([
            'user_id' => Auth::id(),
            'course_id' => courseId(),
            'comment_id' => $copyComment->commentable_id,
            'commentable_type' => 'App\\Models\\Post',
            'is_replay' => true,
            'message' => $copyComment->message,
            'image' =>  $copyComment->image,
            'is_share' => 1,
            'share_user_id' => $user_id->id,
            'post_time' => $copyComment->created_at
        ]);

        $copyPostImages = PostImage::where('comment_id', $copyComment->id)->get();
        foreach ($copyPostImages as $key => $copyPostImage) {
            PostImage::create([
                'comment_id' => $comment->id,
                'image' => $copyPostImage->image,
            ]);
        }


        $comments = Comment::whereNull('comment_id')
            ->orderBy('id', 'DESC')
            ->where('is_share', 0)
            ->where('commentable_type', 'App\Models\Post')
            ->with('postImage', 'like', 'replayComments.replayComments')
            ->get();
            
            
           $user_id->notify(new ShareNotification($userCommentId, $commentId));

        $data = $this->repository->studentPost($comments);
        return response()->json($data);
    }

    public function postEditPost(Request $request)
    {

        $editComment = Comment::findOrFail($request->comment_id);
        $editComment->message = $request->input('message');
        $images = $request->file('image');

        if ($images) {
            $deletePostImages = PostImage::where('comment_id', $editComment->id)->get();
            foreach ($deletePostImages as $key =>  $deletePostImage) {
                $imagePath = public_path('img/' . $deletePostImage);
                if (file_exists($imagePath)) {
                    unlink($imagePath);
                }
                $deletePostImage->delete();
            }

            if ($images && count($images) > 0) {
                if ($images && count($images) > 0) {
                    foreach ($images as $key => $image) {
                        $nameGen = hexdec(uniqid()) . random_int(100000000, 999999999) . '.' . $image->getClientOriginalExtension();
                        $image->move(base_path('public/img'), $nameGen);
                        PostImage::create([
                            'comment_id' => $editComment->id,
                            'image' => isset($nameGen) ? $nameGen : NULL,
                        ]);
                    }
                }
            }
        } else {
            $images = $request->postimage;
            if ($images && count($images) > 0) {
                // Save the first image to the 'image' column
                $firstImage = $images[0];
                // Process remaining images
                $currentImages = $editComment->postImage->pluck('image')->toArray();
                $imagesToDelete = array_diff($currentImages, $images);
                // Delete removed images
                foreach ($imagesToDelete as $deleteImage) {
                    $imagePath = public_path('img/' . $deleteImage);
                    if (file_exists($imagePath)) {
                        unlink($imagePath);
                    }
                    $postImages =  PostImage::where('image', $deleteImage)->get();
                    foreach ($postImages as $key => $postImage) {
                        $postImage->delete();
                    }
                }
            } else {

                // Remove all images if none are provided
                $postsImages = PostImage::where('comment_id', $editComment->id)->get();
                foreach ($postsImages as $postsImage) {
                    $imagePathPostImage = public_path('img/' . $postsImage->image);
                    if (file_exists($imagePathPostImage)) {
                        unlink($imagePathPostImage);
                    }
                    $postsImage->delete();
                }

                // $oldImagePathUnUse = public_path('img/' . $editComment->image);
                // if (file_exists($oldImagePathUnUse)) {
                //     unlink($oldImagePathUnUse);
                // }

                // $editComment->image = null;
            }

            // Save the updated comment
        }

        $editComment->save();
        $comments = Comment::whereNull('comment_id')
            ->orderBy('id', 'DESC')
            ->where('is_share', 0)
            ->where('commentable_type', 'App\Models\Post')
            ->with('postImage', 'like', 'replayComments.replayComments')
            ->get();

        $data = $this->repository->studentPost($comments);
        return response()->json($data);
    }

    public function postDeletePost($id)
    {
        $deleteComment = Comment::findOrFail($id);
        $deletePostImages = PostImage::where('comment_id', $deleteComment->id)->get();
        foreach ($deletePostImages as $key => $deletePostImage) {
            $deletePostImage->delete();
        }
        $deleteComment->delete();
        dd('Ok Deleted');
    }

    public function postDataLoad()
    {
        $comments = Comment::whereNull('comment_id')
            ->orderBy('id', 'DESC')
            ->where('is_share', 0)
            ->where('commentable_type', 'App\Models\Post')
            ->with('postImage', 'like', 'replayComments.replayComments')
            ->get();
        $data = $this->repository->studentPost($comments);
        return response()->json($data);
    }


    public function postDataLoadAbout(Request $request)
    {
        $comments = Comment::whereNull('comment_id')
            ->orderBy('id', 'DESC')
            ->where('user_id', $request->userId)
            ->where('commentable_type', 'App\Models\Post')
            ->with('postImage', 'like', 'replayComments.replayComments')
            ->get();
        $data = $this->repository->studentPost($comments);
        return response()->json($data);
    }

    public function postDataLoadNotification(Request $request){
               
        $notificationId = Notification::where('id',$request->query('notificationId'))->first(); 
        $data = json_decode($notificationId->data, true);

        if(isset($data['mainUserId'])){
            $commentId = $data['mainUserId'];

        }else{
            $commentId = $data['commentId'];
        }
      
        $title = "All Post";
        $comments = Comment::whereNull('comment_id')
            ->orderBy('id', 'DESC')
            ->where('commentable_type', 'App\Models\Post')
            ->with('postImage', 'replayComments.replayComments')
            ->get();
        $user = User::where('id', Auth::id())->first();

        return view('frontend.v2.pages.student.post.newsfeed_notification', compact('title', 'comments', 'user','commentId'));
    }
}
