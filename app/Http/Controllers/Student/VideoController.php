<?php

namespace App\Http\Controllers\Student;

use App\Events\CommentEvent;
use App\Events\ImageUploaded;
use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Course;
use App\Models\CourseChapter;
use App\Models\LiveVideo;
use App\Models\UserVideo;
use App\Models\Video;
use App\Models\Notification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class VideoController extends Controller
{
    public function showVideo(Request $request, $id)
    {

         
        $notificationId = $request->query('notificationId');
        if ($notificationId) {
            $getNotification =  Notification::where('id', $notificationId)->first();
            $getNotification->read_at = Carbon::now();
            $getNotification->save();
        }
        $title = "Video By All Chapters";
        $playVideo = Video::withCount(['comments'])->with(['comments.replayComments', 'chapter', 'course', 'userVideoHitCount'])->findOrFail($id);

        $viewVideoId = "course_video_session_key_" . $playVideo->id;
        $course = Course::with('courseDetails')->findOrFail(stdCourseId(), ['id', 'title']);

        // if ($playVideo->userVideoHitCount->count() >= $course->courseDetails->video_view_permit) {
        //     toast('You can watch the video up to ' . $course->courseDetails->video_view_permit . ' times', 'warning');
        //     return redirect()->route('student.chapter');
        // }



        // $playVideo = Video::withCount(['comments'])->with(['comments.replayComments', 'chapter', 'course', 'userVideoHitCount'])->findOrFail($request->videoId);
        UserVideo::create([
            'user_id' => auth()->id(),
            'course_id' => $playVideo->course->id,
            'course_chapter_id' => $playVideo->chapter->id,
            'video_id' => $playVideo->id,
            'video_type' => 'course',
            'view_count' => 1,
        ]);

        $chapters =  CourseChapter::with(['videos', 'videos.userVideoHitCount'])->where('course_id', stdCourseId())->get();

        return view('frontend.v2.pages.student.video.show_video', compact('title', 'course', 'playVideo', 'chapters'));
    }


    public function showVideoCount(Request $request)
    {

        $playVideo = Video::withCount(['comments'])->with(['comments.replayComments', 'chapter', 'course', 'userVideoHitCount'])->findOrFail($request->videoId);
        UserVideo::create([
            'user_id' => auth()->id(),
            'course_id' => $playVideo->course->id,
            'course_chapter_id' => $playVideo->chapter->id,
            'video_id' => $playVideo->id,
            'video_type' => 'course',
            'view_count' => 1,
        ]);
    }

    public function videoCommentStore(Request $request)
    {

        //    dd($request->all());
        Comment::create([
            'user_id' => Auth::id(),
            'course_id' => courseId(),
            'comment_id' => $request->input('commentId'),
            'is_replay' => $request->input('is_replay') ? $request->input('is_replay') : 0,
            'commentable_id' => $request->input('videoid'),
            'commentable_type' => 'App\\Models\\Video',
            'message' => $request->input('message'),
            'image' => $request->hasFile('image') ? $request->file('image')->store('/images', ['disk' => 'my_files']) : '',
            'comment_user_id' => $request->input('comment_user_id')
        ]);



        $id = $request->input('videoid');


        $title = "Video By All Chapters";

        $playVideo = Video::withCount(['comments'])->with(['comments.replayComments', 'chapter', 'course', 'userVideoHitCount'])->findOrFail($id);

        $comments = Comment::whereNull('comment_id')
            ->orderBy('id', 'DESC')
            ->where('commentable_id', $playVideo->id)
            ->with('replayComments.replayComments')
            ->get();
        $data = '';
        $data .= '<div class="card mb-0 rounded-0">
                          <div class="row">
                       
                          <div class="col-6">
                                <a class="custom-accordion-title collapsed d-block px-3 py-2" data-bs-toggle="collapse"
                                    href="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                                  ' .   $playVideo->comments->count() . ' Comments  <span class="chevron-arrow">
                                                    <i class="fe fe-chevron-down fs-4"></i>
                                                </span>
                                </a>
                            </div>
                    <div class="col-6 text-end">           
                    <div style="text-align: right !important; margin-top: 10px;">
                    <a href="' . route('student.video-comment.refresh') . '" id="commentRefresh" class="refreshComment custom-accordion-title collapsed px-3 py-2 mt-2"><i class="bi bi-arrow-clockwise" style="font-size: 20px;"></i></a>
                </div>    
                </div>
                </div>
                        <div id="collapseFive" class="collapse" aria-labelledby="headingFive"
                            data-bs-parent="#custom-accordion-one">
                            <div class="p-1">
                                <form id="video-on-reply" style="width: 95%; margin: auto;"
                                    action="' . route('student.video-comment.store') . '" method="post"
                                    enctype="multipart/form-data">
                                    ' . csrf_field() . '
                                    <div class="">
                                        <textarea name="message" class="form-control " id="message"></textarea>
                                    </div>
                                    <div class="my-2">
    
                                    <div style="text-align: right !important;">
                                        <img id="loading-on-reply" src="' . asset('img/VAyR.gif') . '" alt="">
                                    </div>
                                         <label for="replycommentImage">
                                                                <div id="imageContainerComplainReply"
                                                                    style="width: 100px; height: auto;">
                                                                </div>
                                                                <i class="mdi mdi-image mdi-24px text-success"></i>
                                                                <input type="file" id="replycommentImage"
                                                                    name="image"
                                                                    class="hidden sr-only imageInputComplainReply"
                                                                    hidden>
                                                            </label>
    
    
                                                            
                                                            
                                        <input type="hidden" name="commentable_id" value="' . $playVideo->id . '">
                                        <input type="hidden" name="videoid" value="' . $playVideo->id . '">
                                        <button type="submit" class="btn disableCheck btn-primary btn-sm float-end">Post</button>
                                    </div>
                                    <div style="text-align: right !important;">
                                        <img id="loading-on-reply" src="' . asset('img/VAyR.gif') . '" alt="">
                                    </div>
                                </form>';

        $data .= '<div class="wrapper">
        <ul id="depthOne" class="list" depth="0" style="--depth: 0;">';


        foreach ($comments as $comment) {

            $commentIds = $comment->id;

            $data .=  '<li class="" style="--nested: true;">
                                                <div class="comment">
                                                    <div class="user">
                                                        <img id="commentUserImage' . $commentIds . '"
                                                            class="img-fluid img img-rounded"
                                                            src="' . ($comment->user->image ? asset($comment->user->image) :  defaultUserImage()) . '" alt=""
                                                            style="border-radius: 50%;">
                                                    </div>';
            $data .= '<div class="comment-margin">
                                                        <div class="comment__body">
                                                            <span><strong class="text-dark">' . $comment->user->name . '</strong>
                                                            </span><br />
    
                                                            <span class="text-dark ">' . $comment->message . '</span>
                                                        </div>';

            if ($comment->image) {
                $data .= '<div class="mt-1">
                                                                <img id="commentImage' . $commentIds . '" class="img-fluid img" src="' . asset('img/' . $comment->image) . '"
                                                                    alt=""
                                                                    style="width: 40%; margin: auto !important; border-radius: 5% !important;">
                                                            </div>';
            }



            $now = Carbon::now();
            $diffInSeconds = $now->diffInSeconds($comment->created_at);
            $diffInMinutes = $now->diffInMinutes($comment->created_at);
            $diffInHours = $now->diffInHours($comment->created_at);
            $diffInDays = $now->diffInDays($comment->created_at);
            $diffInMonths = $now->diffInMonths($comment->created_at);
            $diffInYears = $now->diffInYears($comment->created_at);

            if ($diffInSeconds < 60) {
                $timeDifference = $diffInSeconds . 's';
            } elseif ($diffInMinutes < 60) {
                $timeDifference = $diffInMinutes . 'm';
            } elseif ($diffInHours < 24) {
                $timeDifference = $diffInHours . 'h';
            } elseif ($diffInDays < 30) {
                $timeDifference = $diffInDays . 'D';
            } elseif ($diffInMonths < 12) {
                $timeDifference = $diffInMonths . 'M';
            } else {
                $timeDifference = $diffInYears . 'Y';
            }

            $data .= ' <div class="comment__actions">
                                                            <p>' . $timeDifference . ' </p>
                                                            <p>Like</p>
                                                            <p class="text-muted" id="showCommentsForm' . $commentIds . '"
                                                               >
                                                                Reply</p>';
            if ($comment->user_id == auth()->user()->id || auth()->user()->type == 'super_admin') {

                $data .=  '<p class="text-muted" id="showCommentsEditForm' . $commentIds . '">
                                                                Edit</p>
                                                                <p
                                                                    onclick="deleteVideo(event, \'' .  route('student.video.comment.delete', ['commentId' => $comment->id, 'videoId' => $playVideo->id]) . '\'); return false;">
                                                                    Delete</p>';
            }

            $data .= '<p>' . strlen($comment->message) . 'CH</p>';

            $data .= '</div>
                                                    </div>
                                                </div>
                                                <div id="replay-comment-from"
                                                    style="position: fixed; bottom: 0 !important; z-index: 999 !important; width: 30%; margin: auto !important;">
                                                </div>
                                                <div id="commentsFrom' . $commentIds . '" style="display: none; width: 90%; margin: auto;"
                                                    class="p-2 bg-white mb-2" style="scroll-margin-top: 100px;">
                                                    <form class="complainReplyImage' . $commentIds . '" id="complaint-on-reply' . $commentIds . '"
                                                        action="' . route('student.video-comment.store') . '" method="post"
                                                        enctype="multipart/form-data">
                                                        ' . csrf_field() . '
                                                        <div id="textareaMessage' . $commentIds . '"
                                                            class="form-control editable-div" contenteditable="true">
                                                            <b class="text-primary">' . $comment->user->name . '</b>&nbsp;
                                                        </div>
    
                                                        <input type="hidden" id="hiddenInput' . $commentIds . '"
                                                            name="message">';

            $data .= '<div class="my-2">
                                           <div style="text-align: right !important;">
                                                            <img id="loadingOnReply' . $commentIds . '"
                                                                src="' . asset('img/VAyR.gif') . '" alt=""
                                                                style="height: 40px; width: 40px; display: none;">
                                                        </div>
                                                            <label for="replycommentImage' . $commentIds . '">
                                                                <div id="imageContainerComplainReply' . $commentIds . '"
                                                                    style="width: 100px; height: auto;">
                                                                </div>
                                                                <i class="mdi mdi-image mdi-24px text-success"></i>
                                                                <input type="file" id="replycommentImage' . $commentIds . '"
                                                                    name="image"
                                                                    class="hidden sr-only imageInputVideoReply' . $commentIds . '"
                                                                    hidden>
                                                            </label>
                                                            <input type="hidden" id="commentId" name="commentId"
                                                                value="' . $commentIds  . '">
                                                            <input type="hidden" name="commentable_id"
                                                                value="' . $playVideo->id . '">
                                                            <input type="hidden" name="is_replay" value="1">
                                                            <input type="hidden" name="videoid"
                                                                value="' . $playVideo->id . '">
                                                            <input type="hidden" name="userComment"
                                                                value="' . $comment->user->id . '">
                                                            <button type="submit"
                                                                class="btn btn-primary btn-sm float-end">Post</button>
                                                        </div>
                                                    </form>
                                                </div>
    
                                            <div id="commentsEditFromComment' . $commentIds . '"
                                                    style="display: none; width: 90%; margin: auto;" class="p-2 bg-white mb-2"
                                                    style="scroll-margin-top: 100px;">
                                                    <form class="complainEditImage' . $commentIds . '" id="complaintOnEdit' . $commentIds . '"
                                                        action="' . route('student.video-comment.update') . '" method="post"
                                                        enctype="multipart/form-data">
                                                        ' . csrf_field() . '
                                                        <div id="textareaEditCommentMessage' . $commentIds . '"
                                                            class="form-control textareamessage" contenteditable="true">
                                                            ' . $comment->message . '
                                                        </div>
                                                        <input type="hidden" id="hiddenInputEditMessage' . $commentIds . '"
                                                            name="message">
                                                        <div class="my-2">
                                                         <div style="text-align: right !important;">
                                                            <img id="loading-on-comment-reply' . $commentIds . '"
                                                                src="' . asset('img/VAyR.gif') . '" alt=""
                                                                style="height: 40px; width: 40px; display: none;">
                                                        </div>
                                                            <label for="editImageReply' . $commentIds . '">
                                                                <div id="imageContainerComplainReplyUpdate' . $commentIds . '"
                                                                    style="width: 100px; height: auto;">
                                                                </div>
                                                                <i class="mdi mdi-image mdi-24px text-success"></i>
                                                                <input type="file" id="editImageReply' . $commentIds . '"
                                                                    name="image"
                                                                    class="hidden sr-only imageInputVideoReplyEdit' . $commentIds . '"
                                                                    hidden>
                                                            </label>
                                                            <input type="hidden" id="commentId" name="commentId"
                                                                value="' . $commentIds . '">
                                                            <input type="hidden" id="" name="videoId"
                                                                value="' . $playVideo->id . '">
                                                            <button type="submit"
                                                                class="btn btn-primary btn-sm float-end">Post</button>
                                                        </div>
                                                    </form>
                                                </div>';

            if ($comment->replayComments != null && $comment->replayComments->isNotEmpty()) {

                $data .= '<ul class="list" depth="1" style="--depth: 1">';
                if ($comment->replayComments) {
                    foreach ($comment->replayComments as $index => $reply) {

                        $data .=   '<li style="--nested: true;">
                                                                    <div class="comment">
                                                                        <div class="user">
                                                                            <img id="commentUserImage' . $reply->id . '" class="img-fluid img img-rounded"
                                                                                src="' . ($reply->user->image ? asset($reply->user->image) :  defaultUserImage()) . '"
                                                                                alt="" style="border-radius: 50%;">
                                                                        </div>';


                        $data .=  '<div class="">
    
                                                                            <div class="comment__body">
                                                                                <span><strong
                                                                                        class="text-dark">' . $reply->user->name . '</strong>
                                                                                </span><br />
                                                                                <span class="text-dark">' . $reply->message . '
                                                                                </span>
                                                                            </div>';

                        if ($reply->image) {
                            $data .= '<div class="mt-1">
                                                                                    <img id="commentUserImage' . $reply->id . '" class="img-fluid img"
                                                                                        src="' . asset('img/' . $reply->image) . '"
                                                                                        alt=""
                                                                                        style="width: 40%; margin: auto !important; border-radius: 5% !important;">
                                                                                </div>';
                        }

                        $now = Carbon::now();
                        $diffInSecondsreply = $now->diffInSeconds($reply->created_at);
                        $diffInMinutesreply = $now->diffInMinutes($reply->created_at);
                        $diffInHoursreply = $now->diffInHours($reply->created_at);
                        $diffInDaysreply = $now->diffInDays($reply->created_at);
                        $diffInMonthsreply = $now->diffInMonths($reply->created_at);
                        $diffInYearsreply = $now->diffInYears($reply->created_at);

                        if ($diffInSecondsreply < 60) {
                            $timeDifferencereply = $diffInSecondsreply . 's';
                        } elseif ($diffInMinutesreply < 60) {
                            $timeDifferencereply = $diffInMinutesreply . 'm';
                        } elseif ($diffInHoursreply < 24) {
                            $timeDifferencereply = $diffInHoursreply . 'h';
                        } elseif ($diffInDaysreply < 30) {
                            $timeDifferencereply = $diffInDaysreply . 'D';
                        } elseif ($diffInMonthsreply < 12) {
                            $timeDifferencereply = $diffInMonthsreply . 'M';
                        } else {
                            $timeDifferencereply = $diffInYearsreply . 'Y';
                        }





                        $reply_message = $reply->message;
                        $after_nbsp = strstr($reply_message, '&nbsp;'); // Get the part after &nbsp;
                        $after_nbsp = strip_tags($after_nbsp); // Remove any HTML tags
                        $only_text = trim(str_replace('&nbsp;', '', $after_nbsp)); // Remove &nbsp; and trim spaces
                        $count = strlen($only_text); // Get the length of the remaining string




                        $data .= '<div class="comment__actions">
                                                                                <p>' . $timeDifferencereply . ' </p>
                                                                                <p>Like</p>
                                                                             
                                                                               <p class="text-muted" id="showCommentFormReply' . $reply->id . '"> Reply</p>';

                        if ($comment->user_id == auth()->user()->id || auth()->user()->type == 'super_admin') {


                            $data .= '<p class="text-muted" id="showCommentFormEdit' . $reply->id . '"> Edit</p>';
                            $data .= '<p onclick="deleteVideo(event, \'' . route('student.video.comment.delete', ['commentId' => $reply->id, 'videoId' => $playVideo->id]) . '\'); return false;">Delete</p>';
                        }
                        $data .= ' <p>' .  $count . 'CH</p>';
                        $data .= '</div>
                                                                        </div>
                                                                    </div>
    
                                                                    <div  id="commentsFromReply' . $reply->id . '"
                                                                        style="display: none; width: 90%; margin: auto;"
                                                                        class="p-2 bg-white mb-2"
                                                                        style="scroll-margin-top: 100px;">
                                                                        <form class="complainEditImage' . $reply->id . '"
                                                                            id="complaint-on-reply' . $reply->id . '"
                                                                            action="' . route('student.video-comment.store') . '"
                                                                            method="post" enctype="multipart/form-data">
                                                                            ' . csrf_field() . '
                                                                           <div id="textareaMessageReply' . $reply->id . '"
                                                            class="form-control editable-div" contenteditable="true">
                                                            <b class="text-primary">' . $reply->user->name . '</b>&nbsp;
                                                        </div>
                                                                            <input type="hidden"
                                                                                id="hiddenInputReply' . $reply->id . '"
                                                                                name="message">
                                                                            <div class="my-2">
                                                                              <div style="text-align: right !important;">
                                                                                <img id="loadingOnReply' . $reply->id . '"
                                                                                    src="' . asset('img/VAyR.gif') . '"
                                                                                    alt=""
                                                                                    style="height: 40px; width: 40px; display: none;">
                                                                            </div>
                                                                                <label
                                                                                    for="imageReplyChield' . $reply->id . '">
                                                                                    <div id="imageContainerComplainReplyOne' . $reply->id . '"
                                                                                        style="width: 100px; height: auto;">
                                                                                    </div>
                                                                                    <i class="mdi mdi-image mdi-24px text-success"></i>
                                                                                    <input type="file"
                                                                                        id="imageReplyChield' . $reply->id . '"
                                                                                        name="image"
                                                                                        class="hidden sr-only imageInputVideoReply' . $reply->id . '"
                                                                                        hidden>
                                                                                </label>
                                                                                <input type="hidden" id="commentId"
                                                                                    name="commentId"
                                                                                    value="' . $reply->id . '">
                                                                                <input type="hidden" name="commentable_id"
                                                                                    value="' . $playVideo->id . '">
                                                                                <input type="hidden" name="is_replay"
                                                                                    value="1">
                                                                                <input type="hidden" name="videoid"
                                                                                    value="' . $playVideo->id . '">
                                                                                <input type="hidden" name="userComment"
                                                                                    value="' . $comment->user->id . '">
                                                                                <button type="submit"
                                                                                    class="btn btn-primary btn-sm float-end">Post</button>
                                                                            </div>
                                                                          
                                                                        </form>
                                                                    </div>
    
                                                                     <div id="commentsEditFrom' . $reply->id . '"
                                                    style="display: none; width: 90%; margin: auto;" class="p-2 bg-white mb-2"
                                                    style="scroll-margin-top: 100px;">
                                                    <form class="complainEditImage' . $reply->id . '" id="complaintOnEdit' . $reply->id . '"
                                                        action="' . route('student.video-comment.update') . '" method="post"
                                                        enctype="multipart/form-data">
                                                        ' . csrf_field() . '
                                                        <div id="textareaEditMessageReply' . $reply->id . '"
                                                            class="form-control textareamessage" contenteditable="true">
                                                            ' . $reply->message . '
                                                        </div>
                                                        <input type="hidden" id="hiddenInputEditMessage' . $reply->id . '"
                                                            name="message">
                                                        <div class="my-2">
                                                         <div style="text-align: right !important;">
                                                            <img id="loading-on-comment-reply' . $reply->id . '"
                                                                src="' . asset('img/VAyR.gif') . '" alt=""
                                                                style="height: 40px; width: 40px; display: none;">
                                                        </div>
                                                            <label for="editImageReply' . $reply->id . '">
                                                                <div id="imageContainerComplainReplyUpdate' . $reply->id . '"
                                                                    style="width: 100px; height: auto;">
                                                                </div>
                                                                <i class="mdi mdi-image mdi-24px text-success"></i>
                                                                <input type="file" id="editImageReply' . $reply->id . '"
                                                                    name="image"
                                                                    class="hidden sr-only imageInputVideoReplyEdit' . $reply->id . '"
                                                                    hidden>
                                                            </label>
                                                            <input type="hidden" id="commentId" name="commentId"
                                                                value="' . $reply->id . '">
                                                            <input type="hidden" name="videoId"
                                                                value="' . $playVideo->id . '">
                                                            <button type="submit"
                                                                class="btn btn-primary btn-sm float-end">Post</button>
                                                        </div>
    
                                                       
                                                    </form>
                                                </div>';

                        if ($reply->replayComments != null && $reply->replayComments->isNotEmpty()) {
                            $data .=  '<ul class="list" depth="2" style="--depth: 2">';
                            foreach ($reply->replayComments as $replyData) {
                                $data .=  '<li style="">
                                                                                    <div class="comment">
                                                                                        <div class="user">
                                                                                            <img id="commentUserImage' . $reply->id . '" class="img-fluid img img-rounded"
                                                                                                src="' . ($replyData->user->image ? asset($replyData->user->image) :  defaultUserImage()) . '"
                                                                                                alt=""
                                                                                                style="border-radius: 50%;">
                                                                                        </div>
                                                                             <div class="">
                                                                                            <!-- body -->
                                                                                            <div class="comment__body"
                                                                                                style="text-align: justify !important;">
                                                                                                <span><strong
                                                                                                        class="text-dark">' . $replyData->user->name . '
                                                                                                    </strong></span><br />
                                                                                                <span class="text-dark">
                                                                                                    ' . $replyData->message . '</span>
                                                                                            </div>';
                                if ($replyData->image) {
                                    $data .= '<div class="mt-1">
                                                                                                    <img id="commentImage' . $replyData->id . '" class="img-fluid img"
                                                                                                        src="' . asset('img/' . $replyData->image) . '"
                                                                                                        alt=""
                                                                                                        style="width: 40%; margin: auto !important; border-radius: 5% !important;">
                                                                                                </div>';
                                }

                                $now = Carbon::now();
                                $diffInSecondsreplyData = $now->diffInSeconds($replyData->created_at);
                                $diffInMinutesreplyData = $now->diffInMinutes($replyData->created_at);
                                $diffInHoursreplyData = $now->diffInHours($replyData->created_at);
                                $diffInDaysreplyData = $now->diffInDays($replyData->created_at);
                                $diffInMonthsreplyData = $now->diffInMonths($replyData->created_at);
                                $diffInYearsreplyData = $now->diffInYears($replyData->created_at);

                                if ($diffInSecondsreplyData < 60) {
                                    $timeDifferencereplyData = $diffInSecondsreplyData . 's';
                                } elseif ($diffInMinutesreply < 60) {
                                    $timeDifferencereplyData = $diffInMinutesreplyData . 'm';
                                } elseif ($diffInHoursreplyData < 24) {
                                    $timeDifferencereplyData = $diffInHoursreplyData . 'h';
                                } elseif ($diffInDaysreplyData < 30) {
                                    $timeDifferencereplyData = $diffInDaysreplyData . 'D';
                                } elseif ($diffInMonthsreplyData < 12) {
                                    $timeDifferencereply = $diffInMonthsreplyData . 'M';
                                } else {
                                    $timeDifferencereplyData = $diffInYearsreplyData . 'Y';
                                }

                                $reply_message_data = $replyData->message;
                                $after_nbsp_data = strstr($reply_message_data, '&nbsp;'); // Get the part after &nbsp;
                                $after_nbsp_data = strip_tags($after_nbsp_data); // Remove any HTML tags
                                $only_text_data = trim(str_replace('&nbsp;', '', $after_nbsp_data)); // Remove &nbsp; and trim spaces
                                $count_data = strlen($only_text_data); // Get the length of the remaining string


                                $data .= '<div class="comment__actions">
                                                                                                <p> ' . $timeDifferencereplyData . ' </p>
                        
                                                                                                      <p class="text-muted" id="showCommentFormReplyData' . $replyData->id . '">Reply</p>';
                                if ($replyData->user_id == auth()->user()->id || auth()->user()->type == 'super_admin') {
                                    $data .= '
                                                                                                    <p class="text-muted" id="showCommentFormEditData' . $replyData->id . '">Edit</p>
                                                                                                    <p onclick="deleteVideo(event, \'' . route('student.video.comment.delete', ['commentId' => $replyData->id, 'videoId' => $playVideo->id]) . '\'); return false;">
                                                                                                        Delete
                                                                                                    </p>';
                                }
                                $data .= ' <p>' .  $count_data . 'CH</p>';
                                $data .= '</div>
                                                                                        </div>
                                                                                    </div>
    
    
                                                                                    <div id="commentsReplyData' . $replyData->id . '"
                                                                                        style="display: none; width: 90%; margin: auto;"
                                                                                        class="p-2 bg-white mb-2"
                                                                                        style="scroll-margin-top: 100px;">
                                                                                        <form
                                                                                            class="complainEditImage' . $replyData->id . '"
                                                                                            id="complaint-on-reply' . $replyData->id . '"
                                                                                            action="' . route('student.video-comment.store') . '"
                                                                                            method="post"
                                                                                            enctype="multipart/form-data">
                                                                                            ' . csrf_field() . '
    
                                                                                           <div id="textareaMessageData' . $replyData->id . '"
                                                            class="form-control editable-div" contenteditable="true">
                                                            <b class="text-primary">' . $replyData->user->name . '</b>&nbsp;
                                                        </div>
    
                                                                                            <input type="hidden"
                                                                                                id="hiddenInputReplyData' . $replyData->id . '"
                                                                                                name="message">
    
    
                                                                                            <div class="my-2">
                                                                                               <div
                                                                                                style="text-align: right !important;">
                                                                                                <img id="loadingOnReply' . $replyData->id . '"
                                                                                                    src="' . asset('img/VAyR.gif') . '"
                                                                                                    alt=""
                                                                                                    style="height: 40px; width: 40px; display: none;">
                                                                                            </div>
                                                                                                <label
                                                                                                    for="imageReplyreplyData' . $replyData->id . '">
                                                                                                    <div id="imageContainerComplainReplyData' . $replyData->id . '"
                                                                                                        style="width: 100px; height: auto;">
                                                                                                    </div>
                                                                                                    <i
                                                                                                        class="mdi mdi-image mdi-24px text-success"></i>
                                                                                                    <input type="file"
                                                                                                        id="imageReplyreplyData' . $replyData->id . '"
                                                                                                        name="image"
                                                                                                        class="hidden sr-only imageInputVideoReply' . $replyData->id . '"
                                                                                                        hidden>
                                                                                                </label>
                                                                                                <input type="hidden"
                                                                                                    id="commentId"
                                                                                                    name="commentId"
                                                                                                    value="' . $reply->id . '">
    
                                                                                                <input type="hidden"
                                                                                                    name="commentable_id"
                                                                                                    value="' . $replyData->id . '">
                                                                                                <input type="hidden"
                                                                                                    name="videoid"
                                                                                                    value="' . $playVideo->id . '">
                                                                                                <input type="hidden"
                                                                                                    name="userComment"
                                                                                                    value="' . $replyData->user->id . '">
                                                                                                <input type="hidden"
                                                                                                    name="is_replay"
                                                                                                    value="1">
                                                                                                <button type="submit"
                                                                                                    class="btn btn-primary btn-sm float-end">Post</button>
                                                                                            </div>
                                                                                         
                                                                                        </form>
                                                                                    </div>
    
                                                                                    <div id="videocommentEditTwo' . $replyData->id . '"
                                                                                        style="display: none; width: 90%; margin: auto;"
                                                                                        class="p-2 bg-white mb-2"
                                                                                        style="scroll-margin-top: 100px;">
                                                                                        <form
                                                                                            class="complainReplyImage' . $replyData->id . '"
                                                                                            id="complaintOnEdit' . $replyData->id . '"
                                                                                            action="' . route('student.video-comment.update') . '"
                                                                                            method="post"
                                                                                            enctype="multipart/form-data">
                                                                                            ' . csrf_field() . '
                                                                                            <div id="textareaEditMessageData' . $replyData->id . '"
                                                                                                class="form-control textareamessage"
                                                                                                contenteditable="true">
                                                                                                ' . $replyData->message . '
                                                                                            </div>
                                                                                            <input type="hidden"
                                                                                                id="hiddenInputEditData' . $replyData->id . '"
                                                                                                name="message">
                                                                                            <div class="my-2">
                                                                                             <div
                                                                                                style="text-align: right !important;">
                                                                                                <img id="loading-on-comment-reply' . $replyData->id . '"
                                                                                                    src="' . asset('img/VAyR.gif') . '"
                                                                                                    alt=""
                                                                                                    style="height: 40px; width: 40px; display: none;">
                                                                                            </div>
                                                                                                <label
                                                                                                    for="editImageReplyData' . $replyData->id . '">
    
                                                                                                    <div id="ContainerComplainReplyUpdate' . $replyData->id . '"
                                                                                                        style="width: 100px; height: auto;">
                                                                                                    </div>
                                                                                                    <i
                                                                                                        class="mdi mdi-image mdi-24px text-success"></i>
                                                                                                    <input type="file"
                                                                                                        id="editImageReplyData' . $replyData->id . '"
                                                                                                        name="image"
                                                                                                        class="hidden sr-only imageInputVideoReplyEdit' . $replyData->id . '"
                                                                                                        hidden>
                                                                                                </label>
                                                                                                <input type="hidden"
                                                                                                    id="commentId"
                                                                                                    name="commentId"
                                                                                                    value="' . $replyData->id . '">
                                                                                                <input type="hidden"
                                                                                                    name="videoId"
                                                                                                    value="' . $playVideo->id . '">
                                                                                                <button type="submit"
                                                                                                    class="btn btn-primary btn-sm float-end">Post</button>
                                                                                            </div>
                                                                                           
                                                                                        </form>
                                                                                    </div>
                                                                                
                                                                                </li>';
                            }

                            $data .=  '</ul>';
                        }

                        $data .= '</li>';
                    }
                    $data .=  '</ul>';
                }
            }
            $data .=   '</li>';
        }

        $data .= '</ul>
    
                                      </div>
                            </div>
                        </div>
                    </div>';
        return response()->json($data);
    }

    public function videoCommentStoreReplay(Request $request)
    {
        Comment::create([
            'user_id' => Auth::id(),
            'course_id' => courseId(),
            'comment_id' => $request->input('commentId'),
            'commentable_id' => $request->input('commentable_id'),
            'commentable_type' => 'App\\Models\\Video',
            'is_replay' => true,
            'message' => $request->input('message'),
            'image' => $request->hasFile('image') ? $request->file('image')->store('/images', ['disk' => 'my_files']) : '',
        ]);

        $id = $request->input('commentable_id');


        $title = "Video By All Chapters";

        $playVideo = Video::withCount(['comments'])->with(['comments.replayComments', 'chapter', 'course', 'userVideoHitCount'])->findOrFail($id);

        $comments = Comment::whereNull('comment_id')
            ->orderBy('id', 'DESC')
            ->where('commentable_id', $playVideo->id)
            ->with('replayComments.replayComments')
            ->get();

        $data = '';
        $data .= '<div class="card mb-0 rounded-0">
                          <div class="row">
                       
                          <div class="col-6">
                                <a class="custom-accordion-title collapsed d-block px-3 py-2" data-bs-toggle="collapse"
                                    href="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                                  ' .   $playVideo->comments->count() . ' Comments  <span class="chevron-arrow">
                                                    <i class="fe fe-chevron-down fs-4"></i>
                                                </span>
                                </a>
                            </div>
                    <div class="col-6 text-end">           
                    <div style="text-align: right !important; margin-top: 10px;">
                    <a href="' . route('student.video-comment.refresh') . '" id="commentRefresh" class="refreshComment custom-accordion-title collapsed px-3 py-2 mt-2"><i class="bi bi-arrow-clockwise" style="font-size: 20px;"></i></a>
                </div>    
                </div>
                </div>
                        <div id="collapseFive" class="collapse" aria-labelledby="headingFive"
                            data-bs-parent="#custom-accordion-one">
                            <div class="p-1">
                                <form id="video-on-reply" style="width: 95%; margin: auto;"
                                    action="' . route('student.video-comment.store') . '" method="post"
                                    enctype="multipart/form-data">
                                    ' . csrf_field() . '
                                    <div class="">
                                        <textarea name="message" class="form-control " id="message"></textarea>
                                    </div>
                                    <div class="my-2">
    
                                    <div style="text-align: right !important;">
                                        <img id="loading-on-reply" src="' . asset('img/VAyR.gif') . '" alt="">
                                    </div>
    
                                         <label for="replycommentImage">
                                                                <div id="imageContainerComplainReply"
                                                                    style="width: 100px; height: auto;">
                                                                </div>
                                                                <i class="mdi mdi-image mdi-24px text-success"></i>
                                                                <input type="file" id="replycommentImage"
                                                                    name="image"
                                                                    class="hidden sr-only imageInputComplainReply"
                                                                    hidden>
                                                            </label>
    

                                        <input type="hidden" name="commentable_id" value="' . $playVideo->id . '">
                                        <input type="hidden" name="videoid" value="' . $playVideo->id . '">
                                        <button type="submit" class="btn disableCheck btn-primary btn-sm float-end">Post</button>
                                    </div>
                                    <div style="text-align: right !important;">
                                        <img id="loading-on-reply" src="' . asset('img/VAyR.gif') . '" alt="">
                                    </div>
                                </form>';

        $data .= '<div class="wrapper">
                                    <ul id="depthOne" class="list" depth="0" style="--depth: 0;">';


        foreach ($comments as $comment) {

            $commentIds = $comment->id;

            $data .=  '<li class="" style="--nested: true;">
                                                <div class="comment">
                                                    <div class="user">
                                                        <img id="commentUserImage' . $commentIds . '"
                                                            class="img-fluid img img-rounded"
                                                            src="' . ($comment->user->image ? asset($comment->user->image) :  defaultUserImage()) . '" alt=""
                                                            style="border-radius: 50%;">
                                                    </div>';
            $data .= '<div class="comment-margin">
                                                        <div class="comment__body">
                                                            <span><strong class="text-dark">' . $comment->user->name . '</strong>
                                                            </span><br />
    
                                                            <span class="text-dark ">' . $comment->message . '</span>
                                                        </div>';



            if ($comment->image) {
                $data .= '<div class="mt-1">
                                                                <img id="commentImage' . $commentIds . '" class="img-fluid img" src="' . asset('img/' . $comment->image) . '"
                                                                    alt=""
                                                                    style="width: 40%; margin: auto !important; border-radius: 5% !important;">
                                                            </div>';
            }



            $now = Carbon::now();
            $diffInSeconds = $now->diffInSeconds($comment->created_at);
            $diffInMinutes = $now->diffInMinutes($comment->created_at);
            $diffInHours = $now->diffInHours($comment->created_at);
            $diffInDays = $now->diffInDays($comment->created_at);
            $diffInMonths = $now->diffInMonths($comment->created_at);
            $diffInYears = $now->diffInYears($comment->created_at);

            if ($diffInSeconds < 60) {
                $timeDifference = $diffInSeconds . 's';
            } elseif ($diffInMinutes < 60) {
                $timeDifference = $diffInMinutes . 'm';
            } elseif ($diffInHours < 24) {
                $timeDifference = $diffInHours . 'h';
            } elseif ($diffInDays < 30) {
                $timeDifference = $diffInDays . 'D';
            } elseif ($diffInMonths < 12) {
                $timeDifference = $diffInMonths . 'M';
            } else {
                $timeDifference = $diffInYears . 'Y';
            }

            $data .= ' <div class="comment__actions">
                                                            <p>' . $timeDifference . ' </p>
                                                            <p>Like</p>
                                                            <p class="text-muted" id="showCommentsForm' . $commentIds . '"
                                                               >
                                                                Reply</p>';
            if ($comment->user_id == auth()->user()->id || auth()->user()->type == 'super_admin') {

                $data .=  '<p class="text-muted" id="showCommentsEditForm' . $commentIds . '">
                                                                Edit</p>
                                                                <p
                                                                    onclick="deleteVideo(event, \'' .  route('student.video.comment.delete', ['commentId' => $comment->id, 'videoId' => $playVideo->id]) . '\'); return false;">
                                                                    Delete</p>';
            }

            $data .= '<p>' . strlen($comment->message) . 'CH</p>';

            $data .= '</div>
                                                    </div>
                                                </div>
                                                <div id="replay-comment-from"
                                                    style="position: fixed; bottom: 0 !important; z-index: 999 !important; width: 30%; margin: auto !important;">
                                                </div>
                                                <div id="commentsFrom' . $commentIds . '" style="display: none; width: 90%; margin: auto;"
                                                    class="p-2 bg-white mb-2" style="scroll-margin-top: 100px;">
                                                    <form class="complainReplyImage' . $commentIds . '" id="complaint-on-reply' . $commentIds . '"
                                                        action="' . route('student.video-comment.store') . '" method="post"
                                                        enctype="multipart/form-data">
                                                        ' . csrf_field() . '
                                                        <div id="textareaMessage' . $commentIds . '"
                                                            class="form-control editable-div" contenteditable="true">
                                                            <b class="text-primary">' . $comment->user->name . '</b>&nbsp;
                                                        </div>
    
                                                        <input type="hidden" id="hiddenInput' . $commentIds . '"
                                                            name="message">';

            $data .= '<div class="my-2">
                                           <div style="text-align: right !important;">
                                                            <img id="loadingOnReply' . $commentIds . '"
                                                                src="' . asset('img/VAyR.gif') . '" alt=""
                                                                style="height: 40px; width: 40px; display: none;">
                                                        </div>
                                                            <label for="replycommentImage' . $commentIds . '">
                                                                <div id="imageContainerComplainReply' . $commentIds . '"
                                                                    style="width: 100px; height: auto;">
                                                                </div>
                                                                <i class="mdi mdi-image mdi-24px text-success"></i>
                                                                <input type="file" id="replycommentImage' . $commentIds . '"
                                                                    name="image"
                                                                    class="hidden sr-only imageInputVideoReply' . $commentIds . '"
                                                                    hidden>
                                                            </label>
                                                            <input type="hidden" id="commentId" name="commentId"
                                                                value="' . $commentIds  . '">
                                                            <input type="hidden" name="commentable_id"
                                                                value="' . $playVideo->id . '">
                                                            <input type="hidden" name="is_replay" value="1">
                                                            <input type="hidden" name="videoid"
                                                                value="' . $playVideo->id . '">
                                                            <input type="hidden" name="userComment"
                                                                value="' . $comment->user->id . '">
                                                            <button type="submit"
                                                                class="btn btn-primary btn-sm float-end">Post</button>
                                                        </div>
    
                                                      
                                                    </form>
                                                </div>
    
    
                                            <div id="commentsEditFromComment' . $commentIds . '"
                                                    style="display: none; width: 90%; margin: auto;" class="p-2 bg-white mb-2"
                                                    style="scroll-margin-top: 100px;">
                                                    <form class="complainEditImage' . $commentIds . '" id="complaintOnEdit' . $commentIds . '"
                                                        action="' . route('student.video-comment.update') . '" method="post"
                                                        enctype="multipart/form-data">
                                                        ' . csrf_field() . '
                                                        <div id="textareaEditCommentMessage' . $commentIds . '"
                                                            class="form-control textareamessage" contenteditable="true">
                                                            ' . $comment->message . '
                                                        </div>
                                                        <input type="hidden" id="hiddenInputEditMessage' . $commentIds . '"
                                                            name="message">
                                                        <div class="my-2">
                                                         <div style="text-align: right !important;">
                                                            <img id="loading-on-comment-reply' . $commentIds . '"
                                                                src="' . asset('img/VAyR.gif') . '" alt=""
                                                                style="height: 40px; width: 40px; display: none;">
                                                        </div>
                                                            <label for="editImageReply' . $commentIds . '">
                                                                <div id="imageContainerComplainReplyUpdate' . $commentIds . '"
                                                                    style="width: 100px; height: auto;">
                                                                </div>
                                                                <i class="mdi mdi-image mdi-24px text-success"></i>
                                                                <input type="file" id="editImageReply' . $commentIds . '"
                                                                    name="image"
                                                                    class="hidden sr-only imageInputVideoReplyEdit' . $commentIds . '"
                                                                    hidden>
                                                            </label>
                                                            <input type="hidden" id="commentId" name="commentId"
                                                                value="' . $commentIds . '">
                                                            <input type="hidden" id="" name="videoId"
                                                                value="' . $playVideo->id . '">
                                                            <button type="submit"
                                                                class="btn btn-primary btn-sm float-end">Post</button>
                                                        </div>
    
                                                       
                                                    </form>
                                                </div>';

            if ($comment->replayComments != null && $comment->replayComments->isNotEmpty()) {

                $data .= '<ul class="list" depth="1" style="--depth: 1">';
                if ($comment->replayComments) {
                    foreach ($comment->replayComments as $index => $reply) {

                        $data .=   '<li style="--nested: true;">
                                                                    <div class="comment">
                                                                        <div class="user">
                                                                            <img id="commentUserImage' . $reply->id . '" class="img-fluid img img-rounded"
                                                                                src="' . ($reply->user->image ? asset($reply->user->image) :  defaultUserImage()) . '"
                                                                                alt="" style="border-radius: 50%;">
                                                                        </div>';


                        $data .=  '<div class="">
    
                                                                            <div class="comment__body">
                                                                                <span><strong
                                                                                        class="text-dark">' . $reply->user->name . '</strong>
                                                                                </span><br />
                                                                                <span class="text-dark">' . $reply->message . '
                                                                                </span>
                                                                            </div>';

                        if ($reply->image) {
                            $data .= '<div class="mt-1">
                                                                                    <img id="commentUserImage' . $reply->id . '" class="img-fluid img"
                                                                                        src="' . asset('img/' . $reply->image) . '"
                                                                                        alt=""
                                                                                        style="width: 40%; margin: auto !important; border-radius: 5% !important;">
                                                                                </div>';
                        }

                        $now = Carbon::now();
                        $diffInSecondsreply = $now->diffInSeconds($reply->created_at);
                        $diffInMinutesreply = $now->diffInMinutes($reply->created_at);
                        $diffInHoursreply = $now->diffInHours($reply->created_at);
                        $diffInDaysreply = $now->diffInDays($reply->created_at);
                        $diffInMonthsreply = $now->diffInMonths($reply->created_at);
                        $diffInYearsreply = $now->diffInYears($reply->created_at);

                        if ($diffInSecondsreply < 60) {
                            $timeDifferencereply = $diffInSecondsreply . 's';
                        } elseif ($diffInMinutesreply < 60) {
                            $timeDifferencereply = $diffInMinutesreply . 'm';
                        } elseif ($diffInHoursreply < 24) {
                            $timeDifferencereply = $diffInHoursreply . 'h';
                        } elseif ($diffInDaysreply < 30) {
                            $timeDifferencereply = $diffInDaysreply . 'D';
                        } elseif ($diffInMonthsreply < 12) {
                            $timeDifferencereply = $diffInMonthsreply . 'M';
                        } else {
                            $timeDifferencereply = $diffInYearsreply . 'Y';
                        }





                        $reply_message = $reply->message;
                        $after_nbsp = strstr($reply_message, '&nbsp;'); // Get the part after &nbsp;
                        $after_nbsp = strip_tags($after_nbsp); // Remove any HTML tags
                        $only_text = trim(str_replace('&nbsp;', '', $after_nbsp)); // Remove &nbsp; and trim spaces
                        $count = strlen($only_text); // Get the length of the remaining string




                        $data .= '<div class="comment__actions">
                                                                                <p>' . $timeDifferencereply . ' </p>
                                                                                <p>Like</p>
                                                                             
                                                                               <p class="text-muted" id="showCommentFormReply' . $reply->id . '"> Reply</p>';

                        if ($comment->user_id == auth()->user()->id || auth()->user()->type == 'super_admin') {


                            $data .= '<p class="text-muted" id="showCommentFormEdit' . $reply->id . '"> Edit</p>';
                            $data .= '<p onclick="deleteVideo(event, \'' . route('student.video.comment.delete', ['commentId' => $reply->id, 'videoId' => $playVideo->id]) . '\'); return false;">Delete</p>';
                        }
                        $data .= ' <p>' .  $count . 'CH</p>';
                        $data .= '</div>
                                                                        </div>
                                                                    </div>
    
                                                                    <div  id="commentsFromReply' . $reply->id . '"
                                                                        style="display: none; width: 90%; margin: auto;"
                                                                        class="p-2 bg-white mb-2"
                                                                        style="scroll-margin-top: 100px;">
                                                                        <form class="complainEditImage' . $reply->id . '"
                                                                            id="complaint-on-reply' . $reply->id . '"
                                                                            action="' . route('student.video-comment.store') . '"
                                                                            method="post" enctype="multipart/form-data">
                                                                            ' . csrf_field() . '
                                                                           <div id="textareaMessageReply' . $reply->id . '"
                                                            class="form-control editable-div" contenteditable="true">
                                                            <b class="text-primary">' . $reply->user->name . '</b>&nbsp;
                                                        </div>
                                                                            <input type="hidden"
                                                                                id="hiddenInputReply' . $reply->id . '"
                                                                                name="message">
                                                                            <div class="my-2">
                                                                              <div style="text-align: right !important;">
                                                                                <img id="loadingOnReply' . $reply->id . '"
                                                                                    src="' . asset('img/VAyR.gif') . '"
                                                                                    alt=""
                                                                                    style="height: 40px; width: 40px; display: none;">
                                                                            </div>
                                                                                <label
                                                                                    for="imageReplyChield' . $reply->id . '">
                                                                                    <div id="imageContainerComplainReplyOne' . $reply->id . '"
                                                                                        style="width: 100px; height: auto;">
                                                                                    </div>
                                                                                    <i class="mdi mdi-image mdi-24px text-success"></i>
                                                                                    <input type="file"
                                                                                        id="imageReplyChield' . $reply->id . '"
                                                                                        name="image"
                                                                                        class="hidden sr-only imageInputVideoReply' . $reply->id . '"
                                                                                        hidden>
                                                                                </label>
                                                                                <input type="hidden" id="commentId"
                                                                                    name="commentId"
                                                                                    value="' . $reply->id . '">
                                                                                <input type="hidden" name="commentable_id"
                                                                                    value="' . $playVideo->id . '">
                                                                                <input type="hidden" name="is_replay"
                                                                                    value="1">
                                                                                <input type="hidden" name="videoid"
                                                                                    value="' . $playVideo->id . '">
                                                                                <input type="hidden" name="userComment"
                                                                                    value="' . $comment->user->id . '">
                                                                                <button type="submit"
                                                                                    class="btn btn-primary btn-sm float-end">Post</button>
                                                                            </div>
                                                                          
                                                                        </form>
                                                                    </div>
    
                                                                     <div id="commentsEditFrom' . $reply->id . '"
                                                    style="display: none; width: 90%; margin: auto;" class="p-2 bg-white mb-2"
                                                    style="scroll-margin-top: 100px;">
                                                    <form class="complainEditImage' . $reply->id . '" id="complaintOnEdit' . $reply->id . '"
                                                        action="' . route('student.video-comment.update') . '" method="post"
                                                        enctype="multipart/form-data">
                                                        ' . csrf_field() . '
                                                        <div id="textareaEditMessageReply' . $reply->id . '"
                                                            class="form-control textareamessage" contenteditable="true">
                                                            ' . $reply->message . '
                                                        </div>
                                                        <input type="hidden" id="hiddenInputEditMessage' . $reply->id . '"
                                                            name="message">
                                                        <div class="my-2">
                                                         <div style="text-align: right !important;">
                                                            <img id="loading-on-comment-reply' . $reply->id . '"
                                                                src="' . asset('img/VAyR.gif') . '" alt=""
                                                                style="height: 40px; width: 40px; display: none;">
                                                        </div>
                                                            <label for="editImageReply' . $reply->id . '">
                                                                <div id="imageContainerComplainReplyUpdate' . $reply->id . '"
                                                                    style="width: 100px; height: auto;">
                                                                </div>
                                                                <i class="mdi mdi-image mdi-24px text-success"></i>
                                                                <input type="file" id="editImageReply' . $reply->id . '"
                                                                    name="image"
                                                                    class="hidden sr-only imageInputVideoReplyEdit' . $reply->id . '"
                                                                    hidden>
                                                            </label>
                                                            <input type="hidden" id="commentId" name="commentId"
                                                                value="' . $reply->id . '">
                                                            <input type="hidden" name="videoId"
                                                                value="' . $playVideo->id . '">
                                                            <button type="submit"
                                                                class="btn btn-primary btn-sm float-end">Post</button>
                                                        </div>
    
                                                       
                                                    </form>
                                                </div>
    
    
                                                                    ';

                        if ($reply->replayComments != null && $reply->replayComments->isNotEmpty()) {
                            $data .=  '<ul class="list" depth="2" style="--depth: 2">';
                            foreach ($reply->replayComments as $replyData) {
                                $data .=  '<li style="">
                                                                                    <div class="comment">
                                                                                        <div class="user">
                                                                                            <img id="commentUserImage' . $reply->id . '" class="img-fluid img img-rounded"
                                                                                                src="' . ($replyData->user->image ? asset($replyData->user->image) :  defaultUserImage()) . '"
                                                                                                alt=""
                                                                                                style="border-radius: 50%;">
                                                                                        </div>
                                                                             <div class="">
                                                                                            <!-- body -->
                                                                                            <div class="comment__body"
                                                                                                style="text-align: justify !important;">
                                                                                                <span><strong
                                                                                                        class="text-dark">' . $replyData->user->name . '
                                                                                                    </strong></span><br />
                                                                                                <span class="text-dark">
                                                                                                    ' . $replyData->message . '</span>
                                                                                            </div>';
                                if ($replyData->image) {
                                    $data .= '<div class="mt-1">
                                                                                                    <img id="commentImage' . $replyData->id . '" class="img-fluid img"
                                                                                                        src="' . asset('img/' . $replyData->image) . '"
                                                                                                        alt=""
                                                                                                        style="width: 40%; margin: auto !important; border-radius: 5% !important;">
                                                                                                </div>';
                                }

                                $now = Carbon::now();
                                $diffInSecondsreplyData = $now->diffInSeconds($replyData->created_at);
                                $diffInMinutesreplyData = $now->diffInMinutes($replyData->created_at);
                                $diffInHoursreplyData = $now->diffInHours($replyData->created_at);
                                $diffInDaysreplyData = $now->diffInDays($replyData->created_at);
                                $diffInMonthsreplyData = $now->diffInMonths($replyData->created_at);
                                $diffInYearsreplyData = $now->diffInYears($replyData->created_at);

                                if ($diffInSecondsreplyData < 60) {
                                    $timeDifferencereplyData = $diffInSecondsreplyData . 's';
                                } elseif ($diffInMinutesreply < 60) {
                                    $timeDifferencereplyData = $diffInMinutesreplyData . 'm';
                                } elseif ($diffInHoursreplyData < 24) {
                                    $timeDifferencereplyData = $diffInHoursreplyData . 'h';
                                } elseif ($diffInDaysreplyData < 30) {
                                    $timeDifferencereplyData = $diffInDaysreplyData . 'D';
                                } elseif ($diffInMonthsreplyData < 12) {
                                    $timeDifferencereply = $diffInMonthsreplyData . 'M';
                                } else {
                                    $timeDifferencereplyData = $diffInYearsreplyData . 'Y';
                                }

                                $reply_message_data = $replyData->message;
                                $after_nbsp_data = strstr($reply_message_data, '&nbsp;'); // Get the part after &nbsp;
                                $after_nbsp_data = strip_tags($after_nbsp_data); // Remove any HTML tags
                                $only_text_data = trim(str_replace('&nbsp;', '', $after_nbsp_data)); // Remove &nbsp; and trim spaces
                                $count_data = strlen($only_text_data); // Get the length of the remaining string


                                $data .= '<div class="comment__actions">
                                                                                                <p> ' . $timeDifferencereplyData . ' </p>
                        
                                                                                                      <p class="text-muted" id="showCommentFormReplyData' . $replyData->id . '">Reply</p>';
                                if ($replyData->user_id == auth()->user()->id || auth()->user()->type == 'super_admin') {
                                    $data .= '
                                                                                                    <p class="text-muted" id="showCommentFormEditData' . $replyData->id . '">Edit</p>
                                                                                                    <p onclick="deleteVideo(event, \'' . route('student.video.comment.delete', ['commentId' => $replyData->id, 'videoId' => $playVideo->id]) . '\'); return false;">
                                                                                                        Delete
                                                                                                    </p>';
                                }
                                $data .= ' <p>' .  $count_data . 'CH</p>';
                                $data .= '</div>
                                                                                        </div>
                                                                                    </div>
    
    
                                                                                    <div id="commentsReplyData' . $replyData->id . '"
                                                                                        style="display: none; width: 90%; margin: auto;"
                                                                                        class="p-2 bg-white mb-2"
                                                                                        style="scroll-margin-top: 100px;">
                                                                                        <form
                                                                                            class="complainEditImage' . $replyData->id . '"
                                                                                            id="complaint-on-reply' . $replyData->id . '"
                                                                                            action="' . route('student.video-comment.store') . '"
                                                                                            method="post"
                                                                                            enctype="multipart/form-data">
                                                                                            ' . csrf_field() . '
    
                                                                                           <div id="textareaMessageData' . $replyData->id . '"
                                                            class="form-control editable-div" contenteditable="true">
                                                            <b class="text-primary">' . $replyData->user->name . '</b>&nbsp;
                                                        </div>
    
                                                                                            <input type="hidden"
                                                                                                id="hiddenInputReplyData' . $replyData->id . '"
                                                                                                name="message">
    
    
                                                                                            <div class="my-2">
                                                                                               <div
                                                                                                style="text-align: right !important;">
                                                                                                <img id="loadingOnReply' . $replyData->id . '"
                                                                                                    src="' . asset('img/VAyR.gif') . '"
                                                                                                    alt=""
                                                                                                    style="height: 40px; width: 40px; display: none;">
                                                                                            </div>
                                                                                                <label
                                                                                                    for="imageReplyreplyData' . $replyData->id . '">
                                                                                                    <div id="imageContainerComplainReplyData' . $replyData->id . '"
                                                                                                        style="width: 100px; height: auto;">
                                                                                                    </div>
                                                                                                    <i
                                                                                                        class="mdi mdi-image mdi-24px text-success"></i>
                                                                                                    <input type="file"
                                                                                                        id="imageReplyreplyData' . $replyData->id . '"
                                                                                                        name="image"
                                                                                                        class="hidden sr-only imageInputVideoReply' . $replyData->id . '"
                                                                                                        hidden>
                                                                                                </label>
                                                                                                <input type="hidden"
                                                                                                    id="commentId"
                                                                                                    name="commentId"
                                                                                                    value="' . $reply->id . '">
    
                                                                                                <input type="hidden"
                                                                                                    name="commentable_id"
                                                                                                    value="' . $replyData->id . '">
                                                                                                <input type="hidden"
                                                                                                    name="videoid"
                                                                                                    value="' . $playVideo->id . '">
                                                                                                <input type="hidden"
                                                                                                    name="userComment"
                                                                                                    value="' . $replyData->user->id . '">
                                                                                                <input type="hidden"
                                                                                                    name="is_replay"
                                                                                                    value="1">
                                                                                                <button type="submit"
                                                                                                    class="btn btn-primary btn-sm float-end">Post</button>
                                                                                            </div>
                                                                                         
                                                                                        </form>
                                                                                    </div>
    
                                                                                    <div id="videocommentEditTwo' . $replyData->id . '"
                                                                                        style="display: none; width: 90%; margin: auto;"
                                                                                        class="p-2 bg-white mb-2"
                                                                                        style="scroll-margin-top: 100px;">
                                                                                        <form
                                                                                            class="complainReplyImage' . $replyData->id . '"
                                                                                            id="complaintOnEdit' . $replyData->id . '"
                                                                                            action="' . route('student.video-comment.update') . '"
                                                                                            method="post"
                                                                                            enctype="multipart/form-data">
                                                                                            ' . csrf_field() . '
                                                                                            <div id="textareaEditMessageData' . $replyData->id . '"
                                                                                                class="form-control textareamessage"
                                                                                                contenteditable="true">
                                                                                                ' . $replyData->message . '
                                                                                            </div>
                                                                                            <input type="hidden"
                                                                                                id="hiddenInputEditData' . $replyData->id . '"
                                                                                                name="message">
                                                                                            <div class="my-2">
                                                                                             <div
                                                                                                style="text-align: right !important;">
                                                                                                <img id="loading-on-comment-reply' . $replyData->id . '"
                                                                                                    src="' . asset('img/VAyR.gif') . '"
                                                                                                    alt=""
                                                                                                    style="height: 40px; width: 40px; display: none;">
                                                                                            </div>
                                                                                                <label
                                                                                                    for="editImageReplyData' . $replyData->id . '">
    
                                                                                                    <div id="ContainerComplainReplyUpdate' . $replyData->id . '"
                                                                                                        style="width: 100px; height: auto;">
                                                                                                    </div>
                                                                                                    <i
                                                                                                        class="mdi mdi-image mdi-24px text-success"></i>
                                                                                                    <input type="file"
                                                                                                        id="editImageReplyData' . $replyData->id . '"
                                                                                                        name="image"
                                                                                                        class="hidden sr-only imageInputVideoReplyEdit' . $replyData->id . '"
                                                                                                        hidden>
                                                                                                </label>
                                                                                                <input type="hidden"
                                                                                                    id="commentId"
                                                                                                    name="commentId"
                                                                                                    value="' . $replyData->id . '">
                                                                                                <input type="hidden"
                                                                                                    name="videoId"
                                                                                                    value="' . $playVideo->id . '">
                                                                                                <button type="submit"
                                                                                                    class="btn btn-primary btn-sm float-end">Post</button>
                                                                                            </div>
                                                                                           
                                                                                        </form>
                                                                                    </div>
                                                                                
                                                                                </li>';
                            }

                            $data .=  '</ul>';
                        }

                        $data .= '</li>';
                    }
                    $data .=  '</ul>';
                }
            }
            $data .=   '</li>';
        }

        $data .= '</ul>
    
                                      </div>
                            </div>
                        </div>
                    </div>';
        return response()->json($data);
    }

    public function liveVideo()
    {
        $title = "Live Video";
        $course = Course::with(['courseDetails:id,course_id,video_view_permit'])->findOrFail(stdCourseId());
        $videos = LiveVideo::with(['course', 'userHitCount'])->where('course_id', stdCourseId())->orderBy('serial', 'asc')->paginate(10);
        return view('frontend.v2.pages.student.video.live_video', compact('title', 'course', 'videos'));
    }

    public function singleLiveVideo($id)
    {
        $title = "Live Video";
        $course = Course::findOrFail(stdCourseId());
        $video = LiveVideo::findOrFail($id);
        $videos = LiveVideo::where('course_id',stdCourseId())->with(['userHitCount'])->orderBy('serial', 'asc')->get();

        $viewVideoId = "live_video_session_key_" . $video->id;

        if (!Session::has($viewVideoId)) {
            UserVideo::create([
                'user_id' => auth()->id(),
                'course_id' => stdCourseId(),
                'live_video_id' => $video->id,
                'video_type' => 'live',
                'view_count' => 1,
            ]);
            Session::put($viewVideoId, true);
        }
        return view('frontend.v2.pages.student.video.show_live_video', compact('title', 'course', 'video', 'videos'));
    }


    public function singleLiveVideoAjax(Request $request)
    {     
        // dd($request->all());


        $videoLink = LiveVideo::where('id',$request->videoId)->first();
        // dd($videoLink);

        $data = '<media-player title="Sprite Fight" src="youtube/'. $videoLink->link .'">
               <media-provider></media-provider>
               <media-plyr-layout></media-plyr-layout>
           </media-player>';
       return response()->json($data);

    }

    public function videoCommentDelete($commentId, $videoId)
    {



        $comment = Comment::findOrFail($commentId);

        $subCommentChecks = Comment::where('comment_id', $comment->id)->get();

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



        $title = "Video By All Chapters";
        $playVideo = Video::with([
            'comments' => function ($query) {
                $query->orderBy('created_at', 'desc');
            },
            'comments.replayComments',
            'chapter',
            'course',
            'userVideoHitCount'
        ])->findOrFail($videoId);


        $viewVideoId = "course_video_session_key_" . $playVideo->id;
        $course = Course::with('courseDetails')->findOrFail(stdCourseId(), ['id', 'title']);

        $chapters =  CourseChapter::with(['videos', 'videos.userVideoHitCount'])->where('course_id', stdCourseId())->get();

        $commentsCount =  $playVideo->comments->count();
        $comments = Comment::whereNull('comment_id')
            ->orderBy('id', 'DESC')
            ->where('commentable_id', $playVideo->id)
            ->with('replayComments.replayComments')
            ->get();

        $data = '';
        $data .= '<div class="card mb-0 rounded-0">
                          <div class="row">
                       
                          <div class="col-6">
                                <a class="custom-accordion-title collapsed d-block px-3 py-2" data-bs-toggle="collapse"
                                    href="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                                  ' .   $playVideo->comments->count() . ' Comments  <span class="chevron-arrow">
                                                    <i class="fe fe-chevron-down fs-4"></i>
                                                </span>
                                </a>
                            </div>
                    <div class="col-6 text-end">           
                    <div style="text-align: right !important; margin-top: 10px;">
                    <a href="' . route('student.video-comment.refresh') . '" id="commentRefresh" class="refreshComment custom-accordion-title collapsed px-3 py-2 mt-2"><i class="bi bi-arrow-clockwise" style="font-size: 20px;"></i></a>
                </div>    
                </div>
                </div>
                        <div id="collapseFive" class="collapse" aria-labelledby="headingFive"
                            data-bs-parent="#custom-accordion-one">
                            <div class="p-1">
                                <form id="video-on-reply" style="width: 95%; margin: auto;"
                                    action="' . route('student.video-comment.store') . '" method="post"
                                    enctype="multipart/form-data">
                                    ' . csrf_field() . '
                                    <div class="">
                                        <textarea name="message" class="form-control " id="message"></textarea>
                                    </div>
                                    <div class="my-2">
    
                                    <div style="text-align: right !important;">
                                        <img id="loading-on-reply" src="' . asset('img/VAyR.gif') . '" alt="">
                                    </div>
    
                                         <label for="replycommentImage">
                                                                <div id="imageContainerComplainReply"
                                                                    style="width: 100px; height: auto;">
                                                                </div>
                                                                <i class="mdi mdi-image mdi-24px text-success"></i>
                                                                <input type="file" id="replycommentImage"
                                                                    name="image"
                                                                    class="hidden sr-only imageInputComplainReply"
                                                                    hidden>
                                                            </label>
    
    
                                                            
                                                            
                                        <input type="hidden" name="commentable_id" value="' . $playVideo->id . '">
                                        <input type="hidden" name="videoid" value="' . $playVideo->id . '">
                                        <button type="submit" class="btn disableCheck btn-primary btn-sm float-end">Post</button>
                                    </div>
                                    <div style="text-align: right !important;">
                                        <img id="loading-on-reply" src="' . asset('img/VAyR.gif') . '" alt="">
                                    </div>
                                </form>';

        $data .= '<div class="wrapper">
                                    <ul id="depthOne" class="list" depth="0" style="--depth: 0;">';


        foreach ($comments as $comment) {

            $commentIds = $comment->id;

            $data .=  '<li class="" style="--nested: true;">
                                                <div class="comment">
                                                    <div class="user">
                                                        <img id="commentUserImage' . $commentIds . '"
                                                            class="img-fluid img img-rounded"
                                                            src="' . ($comment->user->image ? asset($comment->user->image) :  defaultUserImage()) . '" alt=""
                                                            style="border-radius: 50%;">
                                                    </div>';
            $data .= '<div class="comment-margin">
                                                        <div class="comment__body">
                                                            <span><strong class="text-dark">' . $comment->user->name . '</strong>
                                                            </span><br />
    
                                                            <span class="text-dark ">' . $comment->message . '</span>
                                                        </div>';



            if ($comment->image) {
                $data .= '<div class="mt-1">
                                                                <img id="commentImage' . $commentIds . '" class="img-fluid img" src="' . asset('img/' . $comment->image) . '"
                                                                    alt=""
                                                                    style="width: 40%; margin: auto !important; border-radius: 5% !important;">
                                                            </div>';
            }



            $now = Carbon::now();
            $diffInSeconds = $now->diffInSeconds($comment->created_at);
            $diffInMinutes = $now->diffInMinutes($comment->created_at);
            $diffInHours = $now->diffInHours($comment->created_at);
            $diffInDays = $now->diffInDays($comment->created_at);
            $diffInMonths = $now->diffInMonths($comment->created_at);
            $diffInYears = $now->diffInYears($comment->created_at);

            if ($diffInSeconds < 60) {
                $timeDifference = $diffInSeconds . 's';
            } elseif ($diffInMinutes < 60) {
                $timeDifference = $diffInMinutes . 'm';
            } elseif ($diffInHours < 24) {
                $timeDifference = $diffInHours . 'h';
            } elseif ($diffInDays < 30) {
                $timeDifference = $diffInDays . 'D';
            } elseif ($diffInMonths < 12) {
                $timeDifference = $diffInMonths . 'M';
            } else {
                $timeDifference = $diffInYears . 'Y';
            }

            $data .= ' <div class="comment__actions">
                                                            <p>' . $timeDifference . ' </p>
                                                            <p>Like</p>
                                                            <p class="text-muted" id="showCommentsForm' . $commentIds . '"
                                                               >
                                                                Reply</p>';
            if ($comment->user_id == auth()->user()->id || auth()->user()->type == 'super_admin') {

                $data .=  '<p class="text-muted" id="showCommentsEditForm' . $commentIds . '">
                                                                Edit</p>
                                                                <p
                                                                    onclick="deleteVideo(event, \'' .  route('student.video.comment.delete', ['commentId' => $comment->id, 'videoId' => $playVideo->id]) . '\'); return false;">
                                                                    Delete</p>';
            }

            $data .= '<p>' . strlen($comment->message) . 'CH</p>';

            $data .= '</div>
                                                    </div>
                                                </div>
                                                <div id="replay-comment-from"
                                                    style="position: fixed; bottom: 0 !important; z-index: 999 !important; width: 30%; margin: auto !important;">
                                                </div>
                                                <div id="commentsFrom' . $commentIds . '" style="display: none; width: 90%; margin: auto;"
                                                    class="p-2 bg-white mb-2" style="scroll-margin-top: 100px;">
                                                    <form class="complainReplyImage' . $commentIds . '" id="complaint-on-reply' . $commentIds . '"
                                                        action="' . route('student.video-comment.store') . '" method="post"
                                                        enctype="multipart/form-data">
                                                        ' . csrf_field() . '
                                                        <div id="textareaMessage' . $commentIds . '"
                                                            class="form-control editable-div" contenteditable="true">
                                                            <b class="text-primary">' . $comment->user->name . '</b>&nbsp;
                                                        </div>
    
                                                        <input type="hidden" id="hiddenInput' . $commentIds . '"
                                                            name="message">';

            $data .= '<div class="my-2">
                                           <div style="text-align: right !important;">
                                                            <img id="loadingOnReply' . $commentIds . '"
                                                                src="' . asset('img/VAyR.gif') . '" alt=""
                                                                style="height: 40px; width: 40px; display: none;">
                                                        </div>
                                                            <label for="replycommentImage' . $commentIds . '">
                                                                <div id="imageContainerComplainReply' . $commentIds . '"
                                                                    style="width: 100px; height: auto;">
                                                                </div>
                                                                <i class="mdi mdi-image mdi-24px text-success"></i>
                                                                <input type="file" id="replycommentImage' . $commentIds . '"
                                                                    name="image"
                                                                    class="hidden sr-only imageInputVideoReply' . $commentIds . '"
                                                                    hidden>
                                                            </label>
                                                            <input type="hidden" id="commentId" name="commentId"
                                                                value="' . $commentIds  . '">
                                                            <input type="hidden" name="commentable_id"
                                                                value="' . $playVideo->id . '">
                                                            <input type="hidden" name="is_replay" value="1">
                                                            <input type="hidden" name="videoid"
                                                                value="' . $playVideo->id . '">
                                                            <input type="hidden" name="userComment"
                                                                value="' . $comment->user->id . '">
                                                            <button type="submit"
                                                                class="btn btn-primary btn-sm float-end">Post</button>
                                                        </div>
    
                                                      
                                                    </form>
                                                </div>
    
    
                                            <div id="commentsEditFromComment' . $commentIds . '"
                                                    style="display: none; width: 90%; margin: auto;" class="p-2 bg-white mb-2"
                                                    style="scroll-margin-top: 100px;">
                                                    <form class="complainEditImage' . $commentIds . '" id="complaintOnEdit' . $commentIds . '"
                                                        action="' . route('student.video-comment.update') . '" method="post"
                                                        enctype="multipart/form-data">
                                                        ' . csrf_field() . '
                                                        <div id="textareaEditCommentMessage' . $commentIds . '"
                                                            class="form-control textareamessage" contenteditable="true">
                                                            ' . $comment->message . '
                                                        </div>
                                                        <input type="hidden" id="hiddenInputEditMessage' . $commentIds . '"
                                                            name="message">
                                                        <div class="my-2">
                                                         <div style="text-align: right !important;">
                                                            <img id="loading-on-comment-reply' . $commentIds . '"
                                                                src="' . asset('img/VAyR.gif') . '" alt=""
                                                                style="height: 40px; width: 40px; display: none;">
                                                        </div>
                                                            <label for="editImageReply' . $commentIds . '">
                                                                <div id="imageContainerComplainReplyUpdate' . $commentIds . '"
                                                                    style="width: 100px; height: auto;">
                                                                </div>
                                                                <i class="mdi mdi-image mdi-24px text-success"></i>
                                                                <input type="file" id="editImageReply' . $commentIds . '"
                                                                    name="image"
                                                                    class="hidden sr-only imageInputVideoReplyEdit' . $commentIds . '"
                                                                    hidden>
                                                            </label>
                                                            <input type="hidden" id="commentId" name="commentId"
                                                                value="' . $commentIds . '">
                                                            <input type="hidden" id="" name="videoId"
                                                                value="' . $playVideo->id . '">
                                                            <button type="submit"
                                                                class="btn btn-primary btn-sm float-end">Post</button>
                                                        </div>
    
                                                       
                                                    </form>
                                                </div>';

            if ($comment->replayComments != null && $comment->replayComments->isNotEmpty()) {

                $data .= '<ul class="list" depth="1" style="--depth: 1">';
                if ($comment->replayComments) {
                    foreach ($comment->replayComments as $index => $reply) {

                        $data .=   '<li style="--nested: true;">
                                                                    <div class="comment">
                                                                        <div class="user">
                                                                            <img id="commentUserImage' . $reply->id . '" class="img-fluid img img-rounded"
                                                                                src="' . ($reply->user->image ? asset($reply->user->image) :  defaultUserImage()) . '"
                                                                                alt="" style="border-radius: 50%;">
                                                                        </div>';


                        $data .=  '<div class="">
    
                                                                            <div class="comment__body">
                                                                                <span><strong
                                                                                        class="text-dark">' . $reply->user->name . '</strong>
                                                                                </span><br />
                                                                                <span class="text-dark">' . $reply->message . '
                                                                                </span>
                                                                            </div>';

                        if ($reply->image) {
                            $data .= '<div class="mt-1">
                                                                                    <img id="commentUserImage' . $reply->id . '" class="img-fluid img"
                                                                                        src="' . asset('img/' . $reply->image) . '"
                                                                                        alt=""
                                                                                        style="width: 40%; margin: auto !important; border-radius: 5% !important;">
                                                                                </div>';
                        }

                        $now = Carbon::now();
                        $diffInSecondsreply = $now->diffInSeconds($reply->created_at);
                        $diffInMinutesreply = $now->diffInMinutes($reply->created_at);
                        $diffInHoursreply = $now->diffInHours($reply->created_at);
                        $diffInDaysreply = $now->diffInDays($reply->created_at);
                        $diffInMonthsreply = $now->diffInMonths($reply->created_at);
                        $diffInYearsreply = $now->diffInYears($reply->created_at);

                        if ($diffInSecondsreply < 60) {
                            $timeDifferencereply = $diffInSecondsreply . 's';
                        } elseif ($diffInMinutesreply < 60) {
                            $timeDifferencereply = $diffInMinutesreply . 'm';
                        } elseif ($diffInHoursreply < 24) {
                            $timeDifferencereply = $diffInHoursreply . 'h';
                        } elseif ($diffInDaysreply < 30) {
                            $timeDifferencereply = $diffInDaysreply . 'D';
                        } elseif ($diffInMonthsreply < 12) {
                            $timeDifferencereply = $diffInMonthsreply . 'M';
                        } else {
                            $timeDifferencereply = $diffInYearsreply . 'Y';
                        }





                        $reply_message = $reply->message;
                        $after_nbsp = strstr($reply_message, '&nbsp;'); // Get the part after &nbsp;
                        $after_nbsp = strip_tags($after_nbsp); // Remove any HTML tags
                        $only_text = trim(str_replace('&nbsp;', '', $after_nbsp)); // Remove &nbsp; and trim spaces
                        $count = strlen($only_text); // Get the length of the remaining string




                        $data .= '<div class="comment__actions">
                                                                                <p>' . $timeDifferencereply . ' </p>
                                                                                <p>Like</p>
                                                                             
                                                                               <p class="text-muted" id="showCommentFormReply' . $reply->id . '"> Reply</p>';

                        if ($comment->user_id == auth()->user()->id || auth()->user()->type == 'super_admin') {


                            $data .= '<p class="text-muted" id="showCommentFormEdit' . $reply->id . '"> Edit</p>';
                            $data .= '<p onclick="deleteVideo(event, \'' . route('student.video.comment.delete', ['commentId' => $reply->id, 'videoId' => $playVideo->id]) . '\'); return false;">Delete</p>';
                        }
                        $data .= ' <p>' .  $count . 'CH</p>';
                        $data .= '</div>
                                                                        </div>
                                                                    </div>
    
                                                                    <div  id="commentsFromReply' . $reply->id . '"
                                                                        style="display: none; width: 90%; margin: auto;"
                                                                        class="p-2 bg-white mb-2"
                                                                        style="scroll-margin-top: 100px;">
                                                                        <form class="complainEditImage' . $reply->id . '"
                                                                            id="complaint-on-reply' . $reply->id . '"
                                                                            action="' . route('student.video-comment.store') . '"
                                                                            method="post" enctype="multipart/form-data">
                                                                            ' . csrf_field() . '
                                                                           <div id="textareaMessageReply' . $reply->id . '"
                                                            class="form-control editable-div" contenteditable="true">
                                                            <b class="text-primary">' . $reply->user->name . '</b>&nbsp;
                                                        </div>
                                                                            <input type="hidden"
                                                                                id="hiddenInputReply' . $reply->id . '"
                                                                                name="message">
                                                                            <div class="my-2">
                                                                              <div style="text-align: right !important;">
                                                                                <img id="loadingOnReply' . $reply->id . '"
                                                                                    src="' . asset('img/VAyR.gif') . '"
                                                                                    alt=""
                                                                                    style="height: 40px; width: 40px; display: none;">
                                                                            </div>
                                                                                <label
                                                                                    for="imageReplyChield' . $reply->id . '">
                                                                                    <div id="imageContainerComplainReplyOne' . $reply->id . '"
                                                                                        style="width: 100px; height: auto;">
                                                                                    </div>
                                                                                    <i class="mdi mdi-image mdi-24px text-success"></i>
                                                                                    <input type="file"
                                                                                        id="imageReplyChield' . $reply->id . '"
                                                                                        name="image"
                                                                                        class="hidden sr-only imageInputVideoReply' . $reply->id . '"
                                                                                        hidden>
                                                                                </label>
                                                                                <input type="hidden" id="commentId"
                                                                                    name="commentId"
                                                                                    value="' . $reply->id . '">
                                                                                <input type="hidden" name="commentable_id"
                                                                                    value="' . $playVideo->id . '">
                                                                                <input type="hidden" name="is_replay"
                                                                                    value="1">
                                                                                <input type="hidden" name="videoid"
                                                                                    value="' . $playVideo->id . '">
                                                                                <input type="hidden" name="userComment"
                                                                                    value="' . $comment->user->id . '">
                                                                                <button type="submit"
                                                                                    class="btn btn-primary btn-sm float-end">Post</button>
                                                                            </div>
                                                                          
                                                                        </form>
                                                                    </div>
    
                                                                     <div id="commentsEditFrom' . $reply->id . '"
                                                    style="display: none; width: 90%; margin: auto;" class="p-2 bg-white mb-2"
                                                    style="scroll-margin-top: 100px;">
                                                    <form class="complainEditImage' . $reply->id . '" id="complaintOnEdit' . $reply->id . '"
                                                        action="' . route('student.video-comment.update') . '" method="post"
                                                        enctype="multipart/form-data">
                                                        ' . csrf_field() . '
                                                        <div id="textareaEditMessageReply' . $reply->id . '"
                                                            class="form-control textareamessage" contenteditable="true">
                                                            ' . $reply->message . '
                                                        </div>
                                                        <input type="hidden" id="hiddenInputEditMessage' . $reply->id . '"
                                                            name="message">
                                                        <div class="my-2">
                                                         <div style="text-align: right !important;">
                                                            <img id="loading-on-comment-reply' . $reply->id . '"
                                                                src="' . asset('img/VAyR.gif') . '" alt=""
                                                                style="height: 40px; width: 40px; display: none;">
                                                        </div>
                                                            <label for="editImageReply' . $reply->id . '">
                                                                <div id="imageContainerComplainReplyUpdate' . $reply->id . '"
                                                                    style="width: 100px; height: auto;">
                                                                </div>
                                                                <i class="mdi mdi-image mdi-24px text-success"></i>
                                                                <input type="file" id="editImageReply' . $reply->id . '"
                                                                    name="image"
                                                                    class="hidden sr-only imageInputVideoReplyEdit' . $reply->id . '"
                                                                    hidden>
                                                            </label>
                                                            <input type="hidden" id="commentId" name="commentId"
                                                                value="' . $reply->id . '">
                                                            <input type="hidden" name="videoId"
                                                                value="' . $playVideo->id . '">
                                                            <button type="submit"
                                                                class="btn btn-primary btn-sm float-end">Post</button>
                                                        </div>
    
                                                       
                                                    </form>
                                                </div>
    
    
                                                                    ';

                        if ($reply->replayComments != null && $reply->replayComments->isNotEmpty()) {
                            $data .=  '<ul class="list" depth="2" style="--depth: 2">';
                            foreach ($reply->replayComments as $replyData) {
                                $data .=  '<li style="">
                                                                                    <div class="comment">
                                                                                        <div class="user">
                                                                                            <img id="commentUserImage' . $reply->id . '" class="img-fluid img img-rounded"
                                                                                                src="' . ($replyData->user->image ? asset($replyData->user->image) :  defaultUserImage()) . '"
                                                                                                alt=""
                                                                                                style="border-radius: 50%;">
                                                                                        </div>
                                                                             <div class="">
                                                                                            <!-- body -->
                                                                                            <div class="comment__body"
                                                                                                style="text-align: justify !important;">
                                                                                                <span><strong
                                                                                                        class="text-dark">' . $replyData->user->name . '
                                                                                                    </strong></span><br />
                                                                                                <span class="text-dark">
                                                                                                    ' . $replyData->message . '</span>
                                                                                            </div>';
                                if ($replyData->image) {
                                    $data .= '<div class="mt-1">
                                                                                                    <img id="commentImage' . $replyData->id . '" class="img-fluid img"
                                                                                                        src="' . asset('img/' . $replyData->image) . '"
                                                                                                        alt=""
                                                                                                        style="width: 40%; margin: auto !important; border-radius: 5% !important;">
                                                                                                </div>';
                                }

                                $now = Carbon::now();
                                $diffInSecondsreplyData = $now->diffInSeconds($replyData->created_at);
                                $diffInMinutesreplyData = $now->diffInMinutes($replyData->created_at);
                                $diffInHoursreplyData = $now->diffInHours($replyData->created_at);
                                $diffInDaysreplyData = $now->diffInDays($replyData->created_at);
                                $diffInMonthsreplyData = $now->diffInMonths($replyData->created_at);
                                $diffInYearsreplyData = $now->diffInYears($replyData->created_at);

                                if ($diffInSecondsreplyData < 60) {
                                    $timeDifferencereplyData = $diffInSecondsreplyData . 's';
                                } elseif ($diffInMinutesreply < 60) {
                                    $timeDifferencereplyData = $diffInMinutesreplyData . 'm';
                                } elseif ($diffInHoursreplyData < 24) {
                                    $timeDifferencereplyData = $diffInHoursreplyData . 'h';
                                } elseif ($diffInDaysreplyData < 30) {
                                    $timeDifferencereplyData = $diffInDaysreplyData . 'D';
                                } elseif ($diffInMonthsreplyData < 12) {
                                    $timeDifferencereply = $diffInMonthsreplyData . 'M';
                                } else {
                                    $timeDifferencereplyData = $diffInYearsreplyData . 'Y';
                                }

                                $reply_message_data = $replyData->message;
                                $after_nbsp_data = strstr($reply_message_data, '&nbsp;'); // Get the part after &nbsp;
                                $after_nbsp_data = strip_tags($after_nbsp_data); // Remove any HTML tags
                                $only_text_data = trim(str_replace('&nbsp;', '', $after_nbsp_data)); // Remove &nbsp; and trim spaces
                                $count_data = strlen($only_text_data); // Get the length of the remaining string


                                $data .= '<div class="comment__actions">
                                                                                                <p> ' . $timeDifferencereplyData . ' </p>
                        
                                                                                                      <p class="text-muted" id="showCommentFormReplyData' . $replyData->id . '">Reply</p>';
                                if ($replyData->user_id == auth()->user()->id || auth()->user()->type == 'super_admin') {
                                    $data .= '
                                                                                                    <p class="text-muted" id="showCommentFormEditData' . $replyData->id . '">Edit</p>
                                                                                                    <p onclick="deleteVideo(event, \'' . route('student.video.comment.delete', ['commentId' => $replyData->id, 'videoId' => $playVideo->id]) . '\'); return false;">
                                                                                                        Delete
                                                                                                    </p>';
                                }
                                $data .= ' <p>' .  $count_data . 'CH</p>';
                                $data .= '</div>
                                                                                        </div>
                                                                                    </div>
    
    
                                                                                    <div id="commentsReplyData' . $replyData->id . '"
                                                                                        style="display: none; width: 90%; margin: auto;"
                                                                                        class="p-2 bg-white mb-2"
                                                                                        style="scroll-margin-top: 100px;">
                                                                                        <form
                                                                                            class="complainEditImage' . $replyData->id . '"
                                                                                            id="complaint-on-reply' . $replyData->id . '"
                                                                                            action="' . route('student.video-comment.store') . '"
                                                                                            method="post"
                                                                                            enctype="multipart/form-data">
                                                                                            ' . csrf_field() . '
    
                                                                                           <div id="textareaMessageData' . $replyData->id . '"
                                                            class="form-control editable-div" contenteditable="true">
                                                            <b class="text-primary">' . $replyData->user->name . '</b>&nbsp;
                                                        </div>
    
                                                                                            <input type="hidden"
                                                                                                id="hiddenInputReplyData' . $replyData->id . '"
                                                                                                name="message">
    
    
                                                                                            <div class="my-2">
                                                                                               <div
                                                                                                style="text-align: right !important;">
                                                                                                <img id="loadingOnReply' . $replyData->id . '"
                                                                                                    src="' . asset('img/VAyR.gif') . '"
                                                                                                    alt=""
                                                                                                    style="height: 40px; width: 40px; display: none;">
                                                                                            </div>
                                                                                                <label
                                                                                                    for="imageReplyreplyData' . $replyData->id . '">
                                                                                                    <div id="imageContainerComplainReplyData' . $replyData->id . '"
                                                                                                        style="width: 100px; height: auto;">
                                                                                                    </div>
                                                                                                    <i
                                                                                                        class="mdi mdi-image mdi-24px text-success"></i>
                                                                                                    <input type="file"
                                                                                                        id="imageReplyreplyData' . $replyData->id . '"
                                                                                                        name="image"
                                                                                                        class="hidden sr-only imageInputVideoReply' . $replyData->id . '"
                                                                                                        hidden>
                                                                                                </label>
                                                                                                <input type="hidden"
                                                                                                    id="commentId"
                                                                                                    name="commentId"
                                                                                                    value="' . $reply->id . '">
    
                                                                                                <input type="hidden"
                                                                                                    name="commentable_id"
                                                                                                    value="' . $replyData->id . '">
                                                                                                <input type="hidden"
                                                                                                    name="videoid"
                                                                                                    value="' . $playVideo->id . '">
                                                                                                <input type="hidden"
                                                                                                    name="userComment"
                                                                                                    value="' . $replyData->user->id . '">
                                                                                                <input type="hidden"
                                                                                                    name="is_replay"
                                                                                                    value="1">
                                                                                                <button type="submit"
                                                                                                    class="btn btn-primary btn-sm float-end">Post</button>
                                                                                            </div>
                                                                                         
                                                                                        </form>
                                                                                    </div>
    
                                                                                    <div id="videocommentEditTwo' . $replyData->id . '"
                                                                                        style="display: none; width: 90%; margin: auto;"
                                                                                        class="p-2 bg-white mb-2"
                                                                                        style="scroll-margin-top: 100px;">
                                                                                        <form
                                                                                            class="complainReplyImage' . $replyData->id . '"
                                                                                            id="complaintOnEdit' . $replyData->id . '"
                                                                                            action="' . route('student.video-comment.update') . '"
                                                                                            method="post"
                                                                                            enctype="multipart/form-data">
                                                                                            ' . csrf_field() . '
                                                                                            <div id="textareaEditMessageData' . $replyData->id . '"
                                                                                                class="form-control textareamessage"
                                                                                                contenteditable="true">
                                                                                                ' . $replyData->message . '
                                                                                            </div>
                                                                                            <input type="hidden"
                                                                                                id="hiddenInputEditData' . $replyData->id . '"
                                                                                                name="message">
                                                                                            <div class="my-2">
                                                                                             <div
                                                                                                style="text-align: right !important;">
                                                                                                <img id="loading-on-comment-reply' . $replyData->id . '"
                                                                                                    src="' . asset('img/VAyR.gif') . '"
                                                                                                    alt=""
                                                                                                    style="height: 40px; width: 40px; display: none;">
                                                                                            </div>
                                                                                                <label
                                                                                                    for="editImageReplyData' . $replyData->id . '">
    
                                                                                                    <div id="ContainerComplainReplyUpdate' . $replyData->id . '"
                                                                                                        style="width: 100px; height: auto;">
                                                                                                    </div>
                                                                                                    <i
                                                                                                        class="mdi mdi-image mdi-24px text-success"></i>
                                                                                                    <input type="file"
                                                                                                        id="editImageReplyData' . $replyData->id . '"
                                                                                                        name="image"
                                                                                                        class="hidden sr-only imageInputVideoReplyEdit' . $replyData->id . '"
                                                                                                        hidden>
                                                                                                </label>
                                                                                                <input type="hidden"
                                                                                                    id="commentId"
                                                                                                    name="commentId"
                                                                                                    value="' . $replyData->id . '">
                                                                                                <input type="hidden"
                                                                                                    name="videoId"
                                                                                                    value="' . $playVideo->id . '">
                                                                                                <button type="submit"
                                                                                                    class="btn btn-primary btn-sm float-end">Post</button>
                                                                                            </div>
                                                                                           
                                                                                        </form>
                                                                                    </div>
                                                                                
                                                                                </li>';
                            }

                            $data .=  '</ul>';
                        }

                        $data .= '</li>';
                    }
                    $data .=  '</ul>';
                }
            }
            $data .=   '</li>';
        }

        $data .= '</ul>
    
                                      </div>
                            </div>
                        </div>
                    </div>';
        return response()->json($data);
    }


    public function videoCommentUpdate(Request $request)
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
            $nameGen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            $image->move(base_path('public/img'), $nameGen);
            $updateComments->image = isset($nameGen) ? $nameGen : null;
        }

        if ($request->message) {
            $updateComments->message = $request->message;
        }

        $updateComments->save();

        $playVideo = Video::withCount(['comments'])->with(['comments.replayComments', 'chapter', 'course', 'userVideoHitCount'])->findOrFail($request->videoId);

        $comments = Comment::whereNull('comment_id')
            ->orderBy('id', 'DESC')
            ->where('commentable_id', $playVideo->id)
            ->with('replayComments.replayComments')
            ->get();

        $data = '';
        $data .= '<div class="card mb-0 rounded-0">
                          <div class="row">
                       
                          <div class="col-6">
                                <a class="custom-accordion-title collapsed d-block px-3 py-2" data-bs-toggle="collapse"
                                    href="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                                  ' .   $playVideo->comments->count() . ' Comments  <span class="chevron-arrow">
                                                    <i class="fe fe-chevron-down fs-4"></i>
                                                </span>
                                </a>
                            </div>
                    <div class="col-6 text-end">           
                    <div style="text-align: right !important; margin-top: 10px;">
                    <a href="' . route('student.video-comment.refresh') . '" id="commentRefresh" class="refreshComment custom-accordion-title collapsed px-3 py-2 mt-2"><i class="bi bi-arrow-clockwise" style="font-size: 20px;"></i></a>
                </div>    
                </div>
                </div>
                        <div id="collapseFive" class="collapse" aria-labelledby="headingFive"
                            data-bs-parent="#custom-accordion-one">
                            <div class="p-1">
                                <form id="video-on-reply" style="width: 95%; margin: auto;"
                                    action="' . route('student.video-comment.store') . '" method="post"
                                    enctype="multipart/form-data">
                                    ' . csrf_field() . '
                                    <div class="">
                                        <textarea name="message" class="form-control " id="message"></textarea>
                                    </div>
                                    <div class="my-2">
    
                                    <div style="text-align: right !important;">
                                        <img id="loading-on-reply" src="' . asset('img/VAyR.gif') . '" alt="">
                                    </div>
    
                                         <label for="replycommentImage">
                                                                <div id="imageContainerComplainReply"
                                                                    style="width: 100px; height: auto;">
                                                                </div>
                                                                <i class="mdi mdi-image mdi-24px text-success"></i>
                                                                <input type="file" id="replycommentImage"
                                                                    name="image"
                                                                    class="hidden sr-only imageInputComplainReply"
                                                                    hidden>
                                                            </label>
    
    
                                                            
                                                            
                                        <input type="hidden" name="commentable_id" value="' . $playVideo->id . '">
                                        <input type="hidden" name="videoid" value="' . $playVideo->id . '">
                                        <button type="submit" class="btn disableCheck btn-primary btn-sm float-end">Post</button>
                                    </div>
                                    <div style="text-align: right !important;">
                                        <img id="loading-on-reply" src="' . asset('img/VAyR.gif') . '" alt="">
                                    </div>
                                </form>';

        $data .= '<div class="wrapper">
                                    <ul id="depthOne" class="list" depth="0" style="--depth: 0;">';


        foreach ($comments as $comment) {

            $commentIds = $comment->id;

            $data .=  '<li class="" style="--nested: true;">
                                                <div class="comment">
                                                    <div class="user">
                                                        <img id="commentUserImage' . $commentIds . '"
                                                            class="img-fluid img img-rounded"
                                                            src="' . ($comment->user->image ? asset($comment->user->image) :  defaultUserImage()) . '" alt=""
                                                            style="border-radius: 50%;">
                                                    </div>';
            $data .= '<div class="comment-margin">
                                                        <div class="comment__body">
                                                            <span><strong class="text-dark">' . $comment->user->name . '</strong>
                                                            </span><br />
    
                                                            <span class="text-dark ">' . $comment->message . '</span>
                                                        </div>';



            if ($comment->image) {
                $data .= '<div class="mt-1">
                                                                <img id="commentImage' . $commentIds . '" class="img-fluid img" src="' . asset('img/' . $comment->image) . '"
                                                                    alt=""
                                                                    style="width: 40%; margin: auto !important; border-radius: 5% !important;">
                                                            </div>';
            }



            $now = Carbon::now();
            $diffInSeconds = $now->diffInSeconds($comment->created_at);
            $diffInMinutes = $now->diffInMinutes($comment->created_at);
            $diffInHours = $now->diffInHours($comment->created_at);
            $diffInDays = $now->diffInDays($comment->created_at);
            $diffInMonths = $now->diffInMonths($comment->created_at);
            $diffInYears = $now->diffInYears($comment->created_at);

            if ($diffInSeconds < 60) {
                $timeDifference = $diffInSeconds . 's';
            } elseif ($diffInMinutes < 60) {
                $timeDifference = $diffInMinutes . 'm';
            } elseif ($diffInHours < 24) {
                $timeDifference = $diffInHours . 'h';
            } elseif ($diffInDays < 30) {
                $timeDifference = $diffInDays . 'D';
            } elseif ($diffInMonths < 12) {
                $timeDifference = $diffInMonths . 'M';
            } else {
                $timeDifference = $diffInYears . 'Y';
            }

            $data .= ' <div class="comment__actions">
                                                            <p>' . $timeDifference . ' </p>
                                                            <p>Like</p>
                                                            <p class="text-muted" id="showCommentsForm' . $commentIds . '"
                                                               >
                                                                Reply</p>';
            if ($comment->user_id == auth()->user()->id || auth()->user()->type == 'super_admin') {

                $data .=  '<p class="text-muted" id="showCommentsEditForm' . $commentIds . '">
                                                                Edit</p>
                                                                <p
                                                                    onclick="deleteVideo(event, \'' .  route('student.video.comment.delete', ['commentId' => $comment->id, 'videoId' => $playVideo->id]) . '\'); return false;">
                                                                    Delete</p>';
            }

            $data .= '<p>' . strlen($comment->message) . 'CH</p>';

            $data .= '</div>
                                                    </div>
                                                </div>
                                                <div id="replay-comment-from"
                                                    style="position: fixed; bottom: 0 !important; z-index: 999 !important; width: 30%; margin: auto !important;">
                                                </div>
                                                <div id="commentsFrom' . $commentIds . '" style="display: none; width: 90%; margin: auto;"
                                                    class="p-2 bg-white mb-2" style="scroll-margin-top: 100px;">
                                                    <form class="complainReplyImage' . $commentIds . '" id="complaint-on-reply' . $commentIds . '"
                                                        action="' . route('student.video-comment.store') . '" method="post"
                                                        enctype="multipart/form-data">
                                                        ' . csrf_field() . '
                                                        <div id="textareaMessage' . $commentIds . '"
                                                            class="form-control editable-div" contenteditable="true">
                                                            <b class="text-primary">' . $comment->user->name . '</b>&nbsp;
                                                        </div>
    
                                                        <input type="hidden" id="hiddenInput' . $commentIds . '"
                                                            name="message">';

            $data .= '<div class="my-2">
                                           <div style="text-align: right !important;">
                                                            <img id="loadingOnReply' . $commentIds . '"
                                                                src="' . asset('img/VAyR.gif') . '" alt=""
                                                                style="height: 40px; width: 40px; display: none;">
                                                        </div>
                                                            <label for="replycommentImage' . $commentIds . '">
                                                                <div id="imageContainerComplainReply' . $commentIds . '"
                                                                    style="width: 100px; height: auto;">
                                                                </div>
                                                                <i class="mdi mdi-image mdi-24px text-success"></i>
                                                                <input type="file" id="replycommentImage' . $commentIds . '"
                                                                    name="image"
                                                                    class="hidden sr-only imageInputVideoReply' . $commentIds . '"
                                                                    hidden>
                                                            </label>
                                                            <input type="hidden" id="commentId" name="commentId"
                                                                value="' . $commentIds  . '">
                                                            <input type="hidden" name="commentable_id"
                                                                value="' . $playVideo->id . '">
                                                            <input type="hidden" name="is_replay" value="1">
                                                            <input type="hidden" name="videoid"
                                                                value="' . $playVideo->id . '">
                                                            <input type="hidden" name="userComment"
                                                                value="' . $comment->user->id . '">
                                                            <button type="submit"
                                                                class="btn btn-primary btn-sm float-end">Post</button>
                                                        </div>
    
                                                      
                                                    </form>
                                                </div>
    
    
                                            <div id="commentsEditFromComment' . $commentIds . '"
                                                    style="display: none; width: 90%; margin: auto;" class="p-2 bg-white mb-2"
                                                    style="scroll-margin-top: 100px;">
                                                    <form class="complainEditImage' . $commentIds . '" id="complaintOnEdit' . $commentIds . '"
                                                        action="' . route('student.video-comment.update') . '" method="post"
                                                        enctype="multipart/form-data">
                                                        ' . csrf_field() . '
                                                        <div id="textareaEditCommentMessage' . $commentIds . '"
                                                            class="form-control textareamessage" contenteditable="true">
                                                            ' . $comment->message . '
                                                        </div>
                                                        <input type="hidden" id="hiddenInputEditMessage' . $commentIds . '"
                                                            name="message">
                                                        <div class="my-2">
                                                         <div style="text-align: right !important;">
                                                            <img id="loading-on-comment-reply' . $commentIds . '"
                                                                src="' . asset('img/VAyR.gif') . '" alt=""
                                                                style="height: 40px; width: 40px; display: none;">
                                                        </div>
                                                            <label for="editImageReply' . $commentIds . '">
                                                                <div id="imageContainerComplainReplyUpdate' . $commentIds . '"
                                                                    style="width: 100px; height: auto;">
                                                                </div>
                                                                <i class="mdi mdi-image mdi-24px text-success"></i>
                                                                <input type="file" id="editImageReply' . $commentIds . '"
                                                                    name="image"
                                                                    class="hidden sr-only imageInputVideoReplyEdit' . $commentIds . '"
                                                                    hidden>
                                                            </label>
                                                            <input type="hidden" id="commentId" name="commentId"
                                                                value="' . $commentIds . '">
                                                            <input type="hidden" id="" name="videoId"
                                                                value="' . $playVideo->id . '">
                                                            <button type="submit"
                                                                class="btn btn-primary btn-sm float-end">Post</button>
                                                        </div>
    
                                                       
                                                    </form>
                                                </div>';

            if ($comment->replayComments != null && $comment->replayComments->isNotEmpty()) {

                $data .= '<ul class="list" depth="1" style="--depth: 1">';
                if ($comment->replayComments) {
                    foreach ($comment->replayComments as $index => $reply) {

                        $data .=   '<li style="--nested: true;">
                                                                    <div class="comment">
                                                                        <div class="user">
                                                                            <img id="commentUserImage' . $reply->id . '" class="img-fluid img img-rounded"
                                                                                src="' . ($reply->user->image ? asset($reply->user->image) :  defaultUserImage()) . '"
                                                                                alt="" style="border-radius: 50%;">
                                                                        </div>';


                        $data .=  '<div class="">
    
                                                                            <div class="comment__body">
                                                                                <span><strong
                                                                                        class="text-dark">' . $reply->user->name . '</strong>
                                                                                </span><br />
                                                                                <span class="text-dark">' . $reply->message . '
                                                                                </span>
                                                                            </div>';

                        if ($reply->image) {
                            $data .= '<div class="mt-1">
                                                                                    <img id="commentUserImage' . $reply->id . '" class="img-fluid img"
                                                                                        src="' . asset('img/' . $reply->image) . '"
                                                                                        alt=""
                                                                                        style="width: 40%; margin: auto !important; border-radius: 5% !important;">
                                                                                </div>';
                        }

                        $now = Carbon::now();
                        $diffInSecondsreply = $now->diffInSeconds($reply->created_at);
                        $diffInMinutesreply = $now->diffInMinutes($reply->created_at);
                        $diffInHoursreply = $now->diffInHours($reply->created_at);
                        $diffInDaysreply = $now->diffInDays($reply->created_at);
                        $diffInMonthsreply = $now->diffInMonths($reply->created_at);
                        $diffInYearsreply = $now->diffInYears($reply->created_at);

                        if ($diffInSecondsreply < 60) {
                            $timeDifferencereply = $diffInSecondsreply . 's';
                        } elseif ($diffInMinutesreply < 60) {
                            $timeDifferencereply = $diffInMinutesreply . 'm';
                        } elseif ($diffInHoursreply < 24) {
                            $timeDifferencereply = $diffInHoursreply . 'h';
                        } elseif ($diffInDaysreply < 30) {
                            $timeDifferencereply = $diffInDaysreply . 'D';
                        } elseif ($diffInMonthsreply < 12) {
                            $timeDifferencereply = $diffInMonthsreply . 'M';
                        } else {
                            $timeDifferencereply = $diffInYearsreply . 'Y';
                        }





                        $reply_message = $reply->message;
                        $after_nbsp = strstr($reply_message, '&nbsp;'); // Get the part after &nbsp;
                        $after_nbsp = strip_tags($after_nbsp); // Remove any HTML tags
                        $only_text = trim(str_replace('&nbsp;', '', $after_nbsp)); // Remove &nbsp; and trim spaces
                        $count = strlen($only_text); // Get the length of the remaining string




                        $data .= '<div class="comment__actions">
                                                                                <p>' . $timeDifferencereply . ' </p>
                                                                                <p>Like</p>
                                                                             
                                                                               <p class="text-muted" id="showCommentFormReply' . $reply->id . '"> Reply</p>';

                        if ($comment->user_id == auth()->user()->id || auth()->user()->type == 'super_admin') {


                            $data .= '<p class="text-muted" id="showCommentFormEdit' . $reply->id . '"> Edit</p>';
                            $data .= '<p onclick="deleteVideo(event, \'' . route('student.video.comment.delete', ['commentId' => $reply->id, 'videoId' => $playVideo->id]) . '\'); return false;">Delete</p>';
                        }
                        $data .= ' <p>' .  $count . 'CH</p>';
                        $data .= '</div>
                                                                        </div>
                                                                    </div>
    
                                                                    <div  id="commentsFromReply' . $reply->id . '"
                                                                        style="display: none; width: 90%; margin: auto;"
                                                                        class="p-2 bg-white mb-2"
                                                                        style="scroll-margin-top: 100px;">
                                                                        <form class="complainEditImage' . $reply->id . '"
                                                                            id="complaint-on-reply' . $reply->id . '"
                                                                            action="' . route('student.video-comment.store') . '"
                                                                            method="post" enctype="multipart/form-data">
                                                                            ' . csrf_field() . '
                                                                           <div id="textareaMessageReply' . $reply->id . '"
                                                            class="form-control editable-div" contenteditable="true">
                                                            <b class="text-primary">' . $reply->user->name . '</b>&nbsp;
                                                        </div>
                                                                            <input type="hidden"
                                                                                id="hiddenInputReply' . $reply->id . '"
                                                                                name="message">
                                                                            <div class="my-2">
                                                                              <div style="text-align: right !important;">
                                                                                <img id="loadingOnReply' . $reply->id . '"
                                                                                    src="' . asset('img/VAyR.gif') . '"
                                                                                    alt=""
                                                                                    style="height: 40px; width: 40px; display: none;">
                                                                            </div>
                                                                                <label
                                                                                    for="imageReplyChield' . $reply->id . '">
                                                                                    <div id="imageContainerComplainReplyOne' . $reply->id . '"
                                                                                        style="width: 100px; height: auto;">
                                                                                    </div>
                                                                                    <i class="mdi mdi-image mdi-24px text-success"></i>
                                                                                    <input type="file"
                                                                                        id="imageReplyChield' . $reply->id . '"
                                                                                        name="image"
                                                                                        class="hidden sr-only imageInputVideoReply' . $reply->id . '"
                                                                                        hidden>
                                                                                </label>
                                                                                <input type="hidden" id="commentId"
                                                                                    name="commentId"
                                                                                    value="' . $reply->id . '">
                                                                                <input type="hidden" name="commentable_id"
                                                                                    value="' . $playVideo->id . '">
                                                                                <input type="hidden" name="is_replay"
                                                                                    value="1">
                                                                                <input type="hidden" name="videoid"
                                                                                    value="' . $playVideo->id . '">
                                                                                <input type="hidden" name="userComment"
                                                                                    value="' . $comment->user->id . '">
                                                                                <button type="submit"
                                                                                    class="btn btn-primary btn-sm float-end">Post</button>
                                                                            </div>
                                                                          
                                                                        </form>
                                                                    </div>
    
                                                                     <div id="commentsEditFrom' . $reply->id . '"
                                                    style="display: none; width: 90%; margin: auto;" class="p-2 bg-white mb-2"
                                                    style="scroll-margin-top: 100px;">
                                                    <form class="complainEditImage' . $reply->id . '" id="complaintOnEdit' . $reply->id . '"
                                                        action="' . route('student.video-comment.update') . '" method="post"
                                                        enctype="multipart/form-data">
                                                        ' . csrf_field() . '
                                                        <div id="textareaEditMessageReply' . $reply->id . '"
                                                            class="form-control textareamessage" contenteditable="true">
                                                            ' . $reply->message . '
                                                        </div>
                                                        <input type="hidden" id="hiddenInputEditMessage' . $reply->id . '"
                                                            name="message">
                                                        <div class="my-2">
                                                         <div style="text-align: right !important;">
                                                            <img id="loading-on-comment-reply' . $reply->id . '"
                                                                src="' . asset('img/VAyR.gif') . '" alt=""
                                                                style="height: 40px; width: 40px; display: none;">
                                                        </div>
                                                            <label for="editImageReply' . $reply->id . '">
                                                                <div id="imageContainerComplainReplyUpdate' . $reply->id . '"
                                                                    style="width: 100px; height: auto;">
                                                                </div>
                                                                <i class="mdi mdi-image mdi-24px text-success"></i>
                                                                <input type="file" id="editImageReply' . $reply->id . '"
                                                                    name="image"
                                                                    class="hidden sr-only imageInputVideoReplyEdit' . $reply->id . '"
                                                                    hidden>
                                                            </label>
                                                            <input type="hidden" id="commentId" name="commentId"
                                                                value="' . $reply->id . '">
                                                            <input type="hidden" name="videoId"
                                                                value="' . $playVideo->id . '">
                                                            <button type="submit"
                                                                class="btn btn-primary btn-sm float-end">Post</button>
                                                        </div>
    
                                                       
                                                    </form>
                                                </div>
    
    
                                                                    ';

                        if ($reply->replayComments != null && $reply->replayComments->isNotEmpty()) {
                            $data .=  '<ul class="list" depth="2" style="--depth: 2">';
                            foreach ($reply->replayComments as $replyData) {
                                $data .=  '<li style="">
                                                                                    <div class="comment">
                                                                                        <div class="user">
                                                                                            <img id="commentUserImage' . $reply->id . '" class="img-fluid img img-rounded"
                                                                                                src="' . ($replyData->user->image ? asset($replyData->user->image) :  defaultUserImage()) . '"
                                                                                                alt=""
                                                                                                style="border-radius: 50%;">
                                                                                        </div>
                                                                             <div class="">
                                                                                            <!-- body -->
                                                                                            <div class="comment__body"
                                                                                                style="text-align: justify !important;">
                                                                                                <span><strong
                                                                                                        class="text-dark">' . $replyData->user->name . '
                                                                                                    </strong></span><br />
                                                                                                <span class="text-dark">
                                                                                                    ' . $replyData->message . '</span>
                                                                                            </div>';
                                if ($replyData->image) {
                                    $data .= '<div class="mt-1">
                                                                                                    <img id="commentImage' . $replyData->id . '" class="img-fluid img"
                                                                                                        src="' . asset('img/' . $replyData->image) . '"
                                                                                                        alt=""
                                                                                                        style="width: 40%; margin: auto !important; border-radius: 5% !important;">
                                                                                                </div>';
                                }

                                $now = Carbon::now();
                                $diffInSecondsreplyData = $now->diffInSeconds($replyData->created_at);
                                $diffInMinutesreplyData = $now->diffInMinutes($replyData->created_at);
                                $diffInHoursreplyData = $now->diffInHours($replyData->created_at);
                                $diffInDaysreplyData = $now->diffInDays($replyData->created_at);
                                $diffInMonthsreplyData = $now->diffInMonths($replyData->created_at);
                                $diffInYearsreplyData = $now->diffInYears($replyData->created_at);

                                if ($diffInSecondsreplyData < 60) {
                                    $timeDifferencereplyData = $diffInSecondsreplyData . 's';
                                } elseif ($diffInMinutesreply < 60) {
                                    $timeDifferencereplyData = $diffInMinutesreplyData . 'm';
                                } elseif ($diffInHoursreplyData < 24) {
                                    $timeDifferencereplyData = $diffInHoursreplyData . 'h';
                                } elseif ($diffInDaysreplyData < 30) {
                                    $timeDifferencereplyData = $diffInDaysreplyData . 'D';
                                } elseif ($diffInMonthsreplyData < 12) {
                                    $timeDifferencereply = $diffInMonthsreplyData . 'M';
                                } else {
                                    $timeDifferencereplyData = $diffInYearsreplyData . 'Y';
                                }

                                $reply_message_data = $replyData->message;
                                $after_nbsp_data = strstr($reply_message_data, '&nbsp;'); // Get the part after &nbsp;
                                $after_nbsp_data = strip_tags($after_nbsp_data); // Remove any HTML tags
                                $only_text_data = trim(str_replace('&nbsp;', '', $after_nbsp_data)); // Remove &nbsp; and trim spaces
                                $count_data = strlen($only_text_data); // Get the length of the remaining string


                                $data .= '<div class="comment__actions">
                                                                                                <p> ' . $timeDifferencereplyData . ' </p>
                        
                                                                                                      <p class="text-muted" id="showCommentFormReplyData' . $replyData->id . '">Reply</p>';
                                if ($replyData->user_id == auth()->user()->id || auth()->user()->type == 'super_admin') {
                                    $data .= '
                                                                                                    <p class="text-muted" id="showCommentFormEditData' . $replyData->id . '">Edit</p>
                                                                                                    <p onclick="deleteVideo(event, \'' . route('student.video.comment.delete', ['commentId' => $replyData->id, 'videoId' => $playVideo->id]) . '\'); return false;">
                                                                                                        Delete
                                                                                                    </p>';
                                }
                                $data .= ' <p>' .  $count_data . 'CH</p>';
                                $data .= '</div>
                                                                                        </div>
                                                                                    </div>
    
    
                                                                                    <div id="commentsReplyData' . $replyData->id . '"
                                                                                        style="display: none; width: 90%; margin: auto;"
                                                                                        class="p-2 bg-white mb-2"
                                                                                        style="scroll-margin-top: 100px;">
                                                                                        <form
                                                                                            class="complainEditImage' . $replyData->id . '"
                                                                                            id="complaint-on-reply' . $replyData->id . '"
                                                                                            action="' . route('student.video-comment.store') . '"
                                                                                            method="post"
                                                                                            enctype="multipart/form-data">
                                                                                            ' . csrf_field() . '
    
                                                                                           <div id="textareaMessageData' . $replyData->id . '"
                                                            class="form-control editable-div" contenteditable="true">
                                                            <b class="text-primary">' . $replyData->user->name . '</b>&nbsp;
                                                        </div>
    
                                                                                            <input type="hidden"
                                                                                                id="hiddenInputReplyData' . $replyData->id . '"
                                                                                                name="message">
    
    
                                                                                            <div class="my-2">
                                                                                               <div
                                                                                                style="text-align: right !important;">
                                                                                                <img id="loadingOnReply' . $replyData->id . '"
                                                                                                    src="' . asset('img/VAyR.gif') . '"
                                                                                                    alt=""
                                                                                                    style="height: 40px; width: 40px; display: none;">
                                                                                            </div>
                                                                                                <label
                                                                                                    for="imageReplyreplyData' . $replyData->id . '">
                                                                                                    <div id="imageContainerComplainReplyData' . $replyData->id . '"
                                                                                                        style="width: 100px; height: auto;">
                                                                                                    </div>
                                                                                                    <i
                                                                                                        class="mdi mdi-image mdi-24px text-success"></i>
                                                                                                    <input type="file"
                                                                                                        id="imageReplyreplyData' . $replyData->id . '"
                                                                                                        name="image"
                                                                                                        class="hidden sr-only imageInputVideoReply' . $replyData->id . '"
                                                                                                        hidden>
                                                                                                </label>
                                                                                                <input type="hidden"
                                                                                                    id="commentId"
                                                                                                    name="commentId"
                                                                                                    value="' . $reply->id . '">
    
                                                                                                <input type="hidden"
                                                                                                    name="commentable_id"
                                                                                                    value="' . $replyData->id . '">
                                                                                                <input type="hidden"
                                                                                                    name="videoid"
                                                                                                    value="' . $playVideo->id . '">
                                                                                                <input type="hidden"
                                                                                                    name="userComment"
                                                                                                    value="' . $replyData->user->id . '">
                                                                                                <input type="hidden"
                                                                                                    name="is_replay"
                                                                                                    value="1">
                                                                                                <button type="submit"
                                                                                                    class="btn btn-primary btn-sm float-end">Post</button>
                                                                                            </div>
                                                                                         
                                                                                        </form>
                                                                                    </div>
    
                                                                                    <div id="videocommentEditTwo' . $replyData->id . '"
                                                                                        style="display: none; width: 90%; margin: auto;"
                                                                                        class="p-2 bg-white mb-2"
                                                                                        style="scroll-margin-top: 100px;">
                                                                                        <form
                                                                                            class="complainReplyImage' . $replyData->id . '"
                                                                                            id="complaintOnEdit' . $replyData->id . '"
                                                                                            action="' . route('student.video-comment.update') . '"
                                                                                            method="post"
                                                                                            enctype="multipart/form-data">
                                                                                            ' . csrf_field() . '
                                                                                            <div id="textareaEditMessageData' . $replyData->id . '"
                                                                                                class="form-control textareamessage"
                                                                                                contenteditable="true">
                                                                                                ' . $replyData->message . '
                                                                                            </div>
                                                                                            <input type="hidden"
                                                                                                id="hiddenInputEditData' . $replyData->id . '"
                                                                                                name="message">
                                                                                            <div class="my-2">
                                                                                             <div
                                                                                                style="text-align: right !important;">
                                                                                                <img id="loading-on-comment-reply' . $replyData->id . '"
                                                                                                    src="' . asset('img/VAyR.gif') . '"
                                                                                                    alt=""
                                                                                                    style="height: 40px; width: 40px; display: none;">
                                                                                            </div>
                                                                                                <label
                                                                                                    for="editImageReplyData' . $replyData->id . '">
    
                                                                                                    <div id="ContainerComplainReplyUpdate' . $replyData->id . '"
                                                                                                        style="width: 100px; height: auto;">
                                                                                                    </div>
                                                                                                    <i
                                                                                                        class="mdi mdi-image mdi-24px text-success"></i>
                                                                                                    <input type="file"
                                                                                                        id="editImageReplyData' . $replyData->id . '"
                                                                                                        name="image"
                                                                                                        class="hidden sr-only imageInputVideoReplyEdit' . $replyData->id . '"
                                                                                                        hidden>
                                                                                                </label>
                                                                                                <input type="hidden"
                                                                                                    id="commentId"
                                                                                                    name="commentId"
                                                                                                    value="' . $replyData->id . '">
                                                                                                <input type="hidden"
                                                                                                    name="videoId"
                                                                                                    value="' . $playVideo->id . '">
                                                                                                <button type="submit"
                                                                                                    class="btn btn-primary btn-sm float-end">Post</button>
                                                                                            </div>
                                                                                           
                                                                                        </form>
                                                                                    </div>
                                                                                
                                                                                </li>';
                            }

                            $data .=  '</ul>';
                        }

                        $data .= '</li>';
                    }
                    $data .=  '</ul>';
                }
            }
            $data .=   '</li>';
        }

        $data .= '</ul>
    
                                      </div>
                            </div>
                        </div>
                    </div>';
        return response()->json($data);
    }



    public function videoCommentLoad(Request $request)
    {

        $id = $request->input('videoId');

        $title = "Video By All Chapters";
        $playVideo = null;
        $playVideo = Video::withCount(['comments'])->with(['comments.replayComments', 'chapter', 'course', 'userVideoHitCount'])->findOrFail($id);
        $comments = null;
        $comments = Comment::whereNull('comment_id')
            ->orderBy('id', 'DESC')
            ->where('commentable_id', $playVideo->id)
            ->with('replayComments.replayComments')
            ->get();

        $viewVideoId = "course_video_session_key_" . $playVideo->id;
        $course = Course::with('courseDetails')->findOrFail(stdCourseId(), ['id', 'title']);

        $chapters =  CourseChapter::with(['videos', 'videos.userVideoHitCount'])->where('course_id', stdCourseId())->get();
        $data = '';
        $data .= '<div class="card mb-0 rounded-0">
                      <div class="row">
                   
                      <div class="col-6">
                            <a class="custom-accordion-title collapsed d-block px-3 py-2" data-bs-toggle="collapse"
                                href="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                              ' .   $playVideo->comments->count() . ' Comments  <span class="chevron-arrow">
                                                <i class="fe fe-chevron-down fs-4"></i>
                                            </span>
                            </a>
                        </div>
                <div class="col-6 text-end">           
                <div style="text-align: right !important; margin-top: 10px;">
                <a href="' . route('student.video-comment.refresh') . '" id="commentRefresh" class="refreshComment custom-accordion-title collapsed px-3 py-2 mt-2"><i class="bi bi-arrow-clockwise" style="font-size: 20px;"></i></a>
            </div>    
            </div>
            </div>
                    <div id="collapseFive" class="collapse" aria-labelledby="headingFive"
                        data-bs-parent="#custom-accordion-one">
                        <div class="p-1">
                            <form id="video-on-reply" style="width: 95%; margin: auto;"
                                action="' . route('student.video-comment.store') . '" method="post"
                                enctype="multipart/form-data">
                                ' . csrf_field() . '
                                <div class="">
                                    <textarea name="message" class="form-control " id="message"></textarea>
                                </div>
                                <div class="my-2">

                                <div style="text-align: right !important;">
                                    <img id="loading-on-reply" src="' . asset('img/VAyR.gif') . '" alt="">
                                </div>

                                     <label for="replycommentImage">
                                                            <div id="imageContainerComplainReply"
                                                                style="width: 100px; height: auto;">
                                                            </div>
                                                            <i class="mdi mdi-image mdi-24px text-success"></i>
                                                            <input type="file" id="replycommentImage"
                                                                name="image"
                                                                class="hidden sr-only imageInputComplainReply"
                                                                hidden>
                                                        </label>                    
                                    <input type="hidden" name="commentable_id" value="' . $playVideo->id . '">
                                    <input type="hidden" name="videoid" value="' . $playVideo->id . '">
                                    <button type="submit" class="btn disableCheck btn-primary btn-sm float-end">Post</button>
                                </div>
                                <div style="text-align: right !important;">
                                    <img id="loading-on-reply" src="' . asset('img/VAyR.gif') . '" alt="">
                                </div>
                            </form>';

        $data .= '<div class="wrapper">
                                <ul id="depthOne" class="list" depth="0" style="--depth: 0;">';


        foreach ($comments as $comment) {

            $commentIds = $comment->id;

            $data .=  '<li class="" style="--nested: true;">
                                            <div class="comment">
                                                <div class="user">


                                                    <img id="commentUserImage' . $commentIds . '"
                                                        class="img-fluid img img-rounded"
                                                        src="' . ($comment->user->image ? asset($comment->user->image) :  defaultUserImage()) . '" alt=""
                                                        style="border-radius: 50%;">


                                                </div>';
            $data .= '<div class="comment-margin">
                                                    <div class="comment__body">
                                                        <span><strong class="text-dark">' . $comment->user->name . '</strong>
                                                        </span><br />

                                                        <span class="text-dark ">' . $comment->message . '</span>
                                                    </div>';



            if ($comment->image) {
                $data .= '<div class="mt-1">
                                                            <img id="commentImage' . $commentIds . '" class="img-fluid img" src="' . asset('img/' . $comment->image) . '"
                                                                alt=""
                                                                style="width: 40%; margin: auto !important; border-radius: 5% !important;">
                                                        </div>';
            }



            $now = Carbon::now();
            $diffInSeconds = $now->diffInSeconds($comment->created_at);
            $diffInMinutes = $now->diffInMinutes($comment->created_at);
            $diffInHours = $now->diffInHours($comment->created_at);
            $diffInDays = $now->diffInDays($comment->created_at);
            $diffInMonths = $now->diffInMonths($comment->created_at);
            $diffInYears = $now->diffInYears($comment->created_at);

            if ($diffInSeconds < 60) {
                $timeDifference = $diffInSeconds . 's';
            } elseif ($diffInMinutes < 60) {
                $timeDifference = $diffInMinutes . 'm';
            } elseif ($diffInHours < 24) {
                $timeDifference = $diffInHours . 'h';
            } elseif ($diffInDays < 30) {
                $timeDifference = $diffInDays . 'D';
            } elseif ($diffInMonths < 12) {
                $timeDifference = $diffInMonths . 'M';
            } else {
                $timeDifference = $diffInYears . 'Y';
            }

            $data .= ' <div class="comment__actions">
                                                        <p>' . $timeDifference . ' </p>
                                                        <p>Like</p>
                                                        <p class="text-muted" id="showCommentsForm' . $commentIds . '"
                                                           >
                                                            Reply</p>';
            if ($comment->user_id == auth()->user()->id || auth()->user()->type == 'super_admin') {

                $data .=  '<p class="text-muted" id="showCommentsEditForm' . $commentIds . '">
                                                            Edit</p>
                                                            <p
                                                                onclick="deleteVideo(event, \'' .  route('student.video.comment.delete', ['commentId' => $comment->id, 'videoId' => $playVideo->id]) . '\'); return false;">
                                                                Delete</p>';
            }

            $data .= '<p>' . strlen($comment->message) . 'CH</p>';

            $data .= '</div>
                                                </div>
                                            </div>
                                            <div id="replay-comment-from"
                                                style="position: fixed; bottom: 0 !important; z-index: 999 !important; width: 30%; margin: auto !important;">
                                            </div>
                                            <div id="commentsFrom' . $commentIds . '" style="display: none; width: 90%; margin: auto;"
                                                class="p-2 bg-white mb-2" style="scroll-margin-top: 100px;">
                                                <form class="complainReplyImage' . $commentIds . '" id="complaint-on-reply' . $commentIds . '"
                                                    action="' . route('student.video-comment.store') . '" method="post"
                                                    enctype="multipart/form-data">
                                                    ' . csrf_field() . '
                                                    <div id="textareaMessage' . $commentIds . '"
                                                        class="form-control editable-div" contenteditable="true">
                                                        <b class="text-primary">' . $comment->user->name . '</b>&nbsp;
                                                    </div>

                                                    <input type="hidden" id="hiddenInput' . $commentIds . '"
                                                        name="message">';

            $data .= '<div class="my-2">
                                       <div style="text-align: right !important;">
                                                        <img id="loadingOnReply' . $commentIds . '"
                                                            src="' . asset('img/VAyR.gif') . '" alt=""
                                                            style="height: 40px; width: 40px; display: none;">
                                                    </div>
                                                        <label for="replycommentImage' . $commentIds . '">
                                                            <div id="imageContainerComplainReply' . $commentIds . '"
                                                                style="width: 100px; height: auto;">
                                                            </div>
                                                            <i class="mdi mdi-image mdi-24px text-success"></i>
                                                            <input type="file" id="replycommentImage' . $commentIds . '"
                                                                name="image"
                                                                class="hidden sr-only imageInputVideoReply' . $commentIds . '"
                                                                hidden>
                                                        </label>
                                                        <input type="hidden" id="commentId" name="commentId"
                                                            value="' . $commentIds  . '">
                                                        <input type="hidden" name="commentable_id"
                                                            value="' . $playVideo->id . '">
                                                        <input type="hidden" name="is_replay" value="1">
                                                        <input type="hidden" name="videoid"
                                                            value="' . $playVideo->id . '">
                                                        <input type="hidden" name="userComment"
                                                            value="' . $comment->user->id . '">
                                                        <button type="submit"
                                                            class="btn btn-primary btn-sm float-end">Post</button>
                                                    </div>

                                                  
                                                </form>
                                            </div>


                                        <div id="commentsEditFromComment' . $commentIds . '"
                                                style="display: none; width: 90%; margin: auto;" class="p-2 bg-white mb-2"
                                                style="scroll-margin-top: 100px;">
                                                <form class="complainEditImage' . $commentIds . '" id="complaintOnEdit' . $commentIds . '"
                                                    action="' . route('student.video-comment.update') . '" method="post"
                                                    enctype="multipart/form-data">
                                                    ' . csrf_field() . '
                                                    <div id="textareaEditCommentMessage' . $commentIds . '"
                                                        class="form-control textareamessage" contenteditable="true">
                                                        ' . $comment->message . '
                                                    </div>
                                                    <input type="hidden" id="hiddenInputEditMessage' . $commentIds . '"
                                                        name="message">
                                                    <div class="my-2">
                                                     <div style="text-align: right !important;">
                                                        <img id="loading-on-comment-reply' . $commentIds . '"
                                                            src="' . asset('img/VAyR.gif') . '" alt=""
                                                            style="height: 40px; width: 40px; display: none;">
                                                    </div>
                                                        <label for="editImageReply' . $commentIds . '">
                                                            <div id="imageContainerComplainReplyUpdate' . $commentIds . '"
                                                                style="width: 100px; height: auto;">
                                                            </div>
                                                            <i class="mdi mdi-image mdi-24px text-success"></i>
                                                            <input type="file" id="editImageReply' . $commentIds . '"
                                                                name="image"
                                                                class="hidden sr-only imageInputVideoReplyEdit' . $commentIds . '"
                                                                hidden>
                                                        </label>
                                                        <input type="hidden" id="commentId" name="commentId"
                                                            value="' . $commentIds . '">
                                                        <input type="hidden" id="" name="videoId"
                                                            value="' . $playVideo->id . '">
                                                        <button type="submit"
                                                            class="btn btn-primary btn-sm float-end">Post</button>
                                                    </div>

                                                   
                                                </form>
                                            </div>';

            if ($comment->replayComments != null && $comment->replayComments->isNotEmpty()) {

                $data .= '<ul class="list" depth="1" style="--depth: 1">';
                if ($comment->replayComments) {
                    foreach ($comment->replayComments as $index => $reply) {

                        $data .=   '<li style="--nested: true;">
                                                                <div class="comment">
                                                                    <div class="user">
                                                                        <img id="commentUserImage' . $reply->id . '" class="img-fluid img img-rounded"
                                                                            src="' . ($reply->user->image ? asset($reply->user->image) :  defaultUserImage()) . '"
                                                                            alt="" style="border-radius: 50%;">
                                                                    </div>';


                        $data .=  '<div class="">

                                                                        <div class="comment__body">
                                                                            <span><strong
                                                                                    class="text-dark">' . $reply->user->name . '</strong>
                                                                            </span><br />
                                                                            <span class="text-dark">' . $reply->message . '
                                                                            </span>
                                                                        </div>';

                        if ($reply->image) {
                            $data .= '<div class="mt-1">
                                                                                <img id="commentUserImage' . $reply->id . '" class="img-fluid img"
                                                                                    src="' . asset('img/' . $reply->image) . '"
                                                                                    alt=""
                                                                                    style="width: 40%; margin: auto !important; border-radius: 5% !important;">
                                                                            </div>';
                        }

                        $now = Carbon::now();
                        $diffInSecondsreply = $now->diffInSeconds($reply->created_at);
                        $diffInMinutesreply = $now->diffInMinutes($reply->created_at);
                        $diffInHoursreply = $now->diffInHours($reply->created_at);
                        $diffInDaysreply = $now->diffInDays($reply->created_at);
                        $diffInMonthsreply = $now->diffInMonths($reply->created_at);
                        $diffInYearsreply = $now->diffInYears($reply->created_at);

                        if ($diffInSecondsreply < 60) {
                            $timeDifferencereply = $diffInSecondsreply . 's';
                        } elseif ($diffInMinutesreply < 60) {
                            $timeDifferencereply = $diffInMinutesreply . 'm';
                        } elseif ($diffInHoursreply < 24) {
                            $timeDifferencereply = $diffInHoursreply . 'h';
                        } elseif ($diffInDaysreply < 30) {
                            $timeDifferencereply = $diffInDaysreply . 'D';
                        } elseif ($diffInMonthsreply < 12) {
                            $timeDifferencereply = $diffInMonthsreply . 'M';
                        } else {
                            $timeDifferencereply = $diffInYearsreply . 'Y';
                        }





                        $reply_message = $reply->message;
                        $after_nbsp = strstr($reply_message, '&nbsp;'); // Get the part after &nbsp;
                        $after_nbsp = strip_tags($after_nbsp); // Remove any HTML tags
                        $only_text = trim(str_replace('&nbsp;', '', $after_nbsp)); // Remove &nbsp; and trim spaces
                        $count = strlen($only_text); // Get the length of the remaining string




                        $data .= '<div class="comment__actions">
                                                                            <p>' . $timeDifferencereply . ' </p>
                                                                            <p>Like</p>
                                                                         
                                                                           <p class="text-muted" id="showCommentFormReply' . $reply->id . '"> Reply</p>';

                        if ($comment->user_id == auth()->user()->id || auth()->user()->type == 'super_admin') {


                            $data .= '<p class="text-muted" id="showCommentFormEdit' . $reply->id . '"> Edit</p>';
                            $data .= '<p onclick="deleteVideo(event, \'' . route('student.video.comment.delete', ['commentId' => $reply->id, 'videoId' => $playVideo->id]) . '\'); return false;">Delete</p>';
                        }
                        $data .= ' <p>' .  $count . 'CH</p>';
                        $data .= '</div>
                                                                    </div>
                                                                </div>

                                                                <div  id="commentsFromReply' . $reply->id . '"
                                                                    style="display: none; width: 90%; margin: auto;"
                                                                    class="p-2 bg-white mb-2"
                                                                    style="scroll-margin-top: 100px;">
                                                                    <form class="complainEditImage' . $reply->id . '"
                                                                        id="complaint-on-reply' . $reply->id . '"
                                                                        action="' . route('student.video-comment.store') . '"
                                                                        method="post" enctype="multipart/form-data">
                                                                        ' . csrf_field() . '
                                                                       <div id="textareaMessageReply' . $reply->id . '"
                                                        class="form-control editable-div" contenteditable="true">
                                                        <b class="text-primary">' . $reply->user->name . '</b>&nbsp;
                                                    </div>
                                                                        <input type="hidden"
                                                                            id="hiddenInputReply' . $reply->id . '"
                                                                            name="message">
                                                                        <div class="my-2">
                                                                          <div style="text-align: right !important;">
                                                                            <img id="loadingOnReply' . $reply->id . '"
                                                                                src="' . asset('img/VAyR.gif') . '"
                                                                                alt=""
                                                                                style="height: 40px; width: 40px; display: none;">
                                                                        </div>
                                                                            <label
                                                                                for="imageReplyChield' . $reply->id . '">
                                                                                <div id="imageContainerComplainReplyOne' . $reply->id . '"
                                                                                    style="width: 100px; height: auto;">
                                                                                </div>
                                                                                <i class="mdi mdi-image mdi-24px text-success"></i>
                                                                                <input type="file"
                                                                                    id="imageReplyChield' . $reply->id . '"
                                                                                    name="image"
                                                                                    class="hidden sr-only imageInputVideoReply' . $reply->id . '"
                                                                                    hidden>
                                                                            </label>
                                                                            <input type="hidden" id="commentId"
                                                                                name="commentId"
                                                                                value="' . $reply->id . '">
                                                                            <input type="hidden" name="commentable_id"
                                                                                value="' . $playVideo->id . '">
                                                                            <input type="hidden" name="is_replay"
                                                                                value="1">
                                                                            <input type="hidden" name="videoid"
                                                                                value="' . $playVideo->id . '">
                                                                            <input type="hidden" name="userComment"
                                                                                value="' . $comment->user->id . '">
                                                                            <button type="submit"
                                                                                class="btn btn-primary btn-sm float-end">Post</button>
                                                                        </div>
                                                                      
                                                                    </form>
                                                                </div>

                                                                 <div id="commentsEditFrom' . $reply->id . '"
                                                style="display: none; width: 90%; margin: auto;" class="p-2 bg-white mb-2"
                                                style="scroll-margin-top: 100px;">
                                                <form class="complainEditImage' . $reply->id . '" id="complaintOnEdit' . $reply->id . '"
                                                    action="' . route('student.video-comment.update') . '" method="post"
                                                    enctype="multipart/form-data">
                                                    ' . csrf_field() . '
                                                    <div id="textareaEditMessageReply' . $reply->id . '"
                                                        class="form-control textareamessage" contenteditable="true">
                                                        ' . $reply->message . '
                                                    </div>
                                                    <input type="hidden" id="hiddenInputEditMessage' . $reply->id . '"
                                                        name="message">
                                                    <div class="my-2">
                                                     <div style="text-align: right !important;">
                                                        <img id="loading-on-comment-reply' . $reply->id . '"
                                                            src="' . asset('img/VAyR.gif') . '" alt=""
                                                            style="height: 40px; width: 40px; display: none;">
                                                    </div>
                                                        <label for="editImageReply' . $reply->id . '">
                                                            <div id="imageContainerComplainReplyUpdate' . $reply->id . '"
                                                                style="width: 100px; height: auto;">
                                                            </div>
                                                            <i class="mdi mdi-image mdi-24px text-success"></i>
                                                            <input type="file" id="editImageReply' . $reply->id . '"
                                                                name="image"
                                                                class="hidden sr-only imageInputVideoReplyEdit' . $reply->id . '"
                                                                hidden>
                                                        </label>
                                                        <input type="hidden" id="commentId" name="commentId"
                                                            value="' . $reply->id . '">
                                                        <input type="hidden" name="videoId"
                                                            value="' . $playVideo->id . '">
                                                        <button type="submit"
                                                            class="btn btn-primary btn-sm float-end">Post</button>
                                                    </div>

                                                   
                                                </form>
                                            </div>';
                        if ($reply->replayComments != null && $reply->replayComments->isNotEmpty()) {
                            $data .=  '<ul class="list" depth="2" style="--depth: 2">';
                            foreach ($reply->replayComments as $replyData) {
                                $data .=  '<li style="">
                                                                                <div class="comment">
                                                                                    <div class="user">
                                                                                        <img id="commentUserImage' . $reply->id . '" class="img-fluid img img-rounded"
                                                                                            src="' . ($replyData->user->image ? asset($replyData->user->image) :  defaultUserImage()) . '"
                                                                                            alt=""
                                                                                            style="border-radius: 50%;">
                                                                                    </div>
                                                                         <div class="">
                                                                                        <!-- body -->
                                                                                        <div class="comment__body"
                                                                                            style="text-align: justify !important;">
                                                                                            <span><strong
                                                                                                    class="text-dark">' . $replyData->user->name . '
                                                                                                </strong></span><br />
                                                                                            <span class="text-dark">
                                                                                                ' . $replyData->message . '</span>
                                                                                        </div>';
                                if ($replyData->image) {
                                    $data .= '<div class="mt-1">
                                                                                                <img id="commentImage' . $replyData->id . '" class="img-fluid img"
                                                                                                    src="' . asset('img/' . $replyData->image) . '"
                                                                                                    alt=""
                                                                                                    style="width: 40%; margin: auto !important; border-radius: 5% !important;">
                                                                                            </div>';
                                }

                                $now = Carbon::now();
                                $diffInSecondsreplyData = $now->diffInSeconds($replyData->created_at);
                                $diffInMinutesreplyData = $now->diffInMinutes($replyData->created_at);
                                $diffInHoursreplyData = $now->diffInHours($replyData->created_at);
                                $diffInDaysreplyData = $now->diffInDays($replyData->created_at);
                                $diffInMonthsreplyData = $now->diffInMonths($replyData->created_at);
                                $diffInYearsreplyData = $now->diffInYears($replyData->created_at);
                                $timeDifferencereplyData = '';
                                if ($diffInSecondsreplyData < 60) {
                                    $timeDifferencereplyData = $diffInSecondsreplyData . 's';
                                } elseif ($diffInMinutesreply < 60) {
                                    $timeDifferencereplyData = $diffInMinutesreplyData . 'm';
                                } elseif ($diffInHoursreplyData < 24) {
                                    $timeDifferencereplyData = $diffInHoursreplyData . 'h';
                                } elseif ($diffInDaysreplyData < 30) {
                                    $timeDifferencereplyData = $diffInDaysreplyData . 'D';
                                } elseif ($diffInMonthsreplyData < 12) {
                                    $timeDifferencereply = $diffInMonthsreplyData . 'M';
                                } else {
                                    $timeDifferencereplyData = $diffInYearsreplyData . 'Y';
                                }

                                $reply_message_data = $replyData->message;
                                $after_nbsp_data = strstr($reply_message_data, '&nbsp;'); // Get the part after &nbsp;
                                $after_nbsp_data = strip_tags($after_nbsp_data); // Remove any HTML tags
                                $only_text_data = trim(str_replace('&nbsp;', '', $after_nbsp_data)); // Remove &nbsp; and trim spaces
                                $count_data = strlen($only_text_data); // Get the length of the remaining string


                                $data .= '<div class="comment__actions">
                                                                                            <p> ' . $timeDifferencereplyData . ' </p>
                    
                                                                                                  <p class="text-muted" id="showCommentFormReplyData' . $replyData->id . '">Reply</p>';
                                if ($replyData->user_id == auth()->user()->id || auth()->user()->type == 'super_admin') {
                                    $data .= '
                                                                                                <p class="text-muted" id="showCommentFormEditData' . $replyData->id . '">Edit</p>
                                                                                                <p onclick="deleteVideo(event, \'' . route('student.video.comment.delete', ['commentId' => $replyData->id, 'videoId' => $playVideo->id]) . '\'); return false;">
                                                                                                    Delete
                                                                                                </p>';
                                }
                                $data .= ' <p>' .  $count_data . 'CH</p>';
                                $data .= '</div>
                                                                                    </div>
                                                                                </div>


                                                                                <div id="commentsReplyData' . $replyData->id . '"
                                                                                    style="display: none; width: 90%; margin: auto;"
                                                                                    class="p-2 bg-white mb-2"
                                                                                    style="scroll-margin-top: 100px;">
                                                                                    <form
                                                                                        class="complainEditImage' . $replyData->id . '"
                                                                                        id="complaint-on-reply' . $replyData->id . '"
                                                                                        action="' . route('student.video-comment.store') . '"
                                                                                        method="post"
                                                                                        enctype="multipart/form-data">
                                                                                        ' . csrf_field() . '

                                                                                       <div id="textareaMessageData' . $replyData->id . '"
                                                        class="form-control editable-div" contenteditable="true">
                                                        <b class="text-primary">' . $replyData->user->name . '</b>&nbsp;
                                                    </div>

                                                                                        <input type="hidden"
                                                                                            id="hiddenInputReplyData' . $replyData->id . '"
                                                                                            name="message">


                                                                                        <div class="my-2">
                                                                                           <div
                                                                                            style="text-align: right !important;">
                                                                                            <img id="loadingOnReply' . $replyData->id . '"
                                                                                                src="' . asset('img/VAyR.gif') . '"
                                                                                                alt=""
                                                                                                style="height: 40px; width: 40px; display: none;">
                                                                                        </div>
                                                                                            <label
                                                                                                for="imageReplyreplyData' . $replyData->id . '">
                                                                                                <div id="imageContainerComplainReplyData' . $replyData->id . '"
                                                                                                    style="width: 100px; height: auto;">
                                                                                                </div>
                                                                                                <i
                                                                                                    class="mdi mdi-image mdi-24px text-success"></i>
                                                                                                <input type="file"
                                                                                                    id="imageReplyreplyData' . $replyData->id . '"
                                                                                                    name="image"
                                                                                                    class="hidden sr-only imageInputVideoReply' . $replyData->id . '"
                                                                                                    hidden>
                                                                                            </label>
                                                                                            <input type="hidden"
                                                                                                id="commentId"
                                                                                                name="commentId"
                                                                                                value="' . $reply->id . '">

                                                                                            <input type="hidden"
                                                                                                name="commentable_id"
                                                                                                value="' . $replyData->id . '">
                                                                                            <input type="hidden"
                                                                                                name="videoid"
                                                                                                value="' . $playVideo->id . '">
                                                                                            <input type="hidden"
                                                                                                name="userComment"
                                                                                                value="' . $replyData->user->id . '">
                                                                                            <input type="hidden"
                                                                                                name="is_replay"
                                                                                                value="1">
                                                                                            <button type="submit"
                                                                                                class="btn btn-primary btn-sm float-end">Post</button>
                                                                                        </div>
                                                                                     
                                                                                    </form>
                                                                                </div>

                                                                                <div id="videocommentEditTwo' . $replyData->id . '"
                                                                                    style="display: none; width: 90%; margin: auto;"
                                                                                    class="p-2 bg-white mb-2"
                                                                                    style="scroll-margin-top: 100px;">
                                                                                    <form
                                                                                        class="complainReplyImage' . $replyData->id . '"
                                                                                        id="complaintOnEdit' . $replyData->id . '"
                                                                                        action="' . route('student.video-comment.update') . '"
                                                                                        method="post"
                                                                                        enctype="multipart/form-data">
                                                                                        ' . csrf_field() . '
                                                                                        <div id="textareaEditMessageData' . $replyData->id . '"
                                                                                            class="form-control textareamessage"
                                                                                            contenteditable="true">
                                                                                            ' . $replyData->message . '
                                                                                        </div>
                                                                                        <input type="hidden"
                                                                                            id="hiddenInputEditData' . $replyData->id . '"
                                                                                            name="message">
                                                                                        <div class="my-2">
                                                                                         <div
                                                                                            style="text-align: right !important;">
                                                                                            <img id="loading-on-comment-reply' . $replyData->id . '"
                                                                                                src="' . asset('img/VAyR.gif') . '"
                                                                                                alt=""
                                                                                                style="height: 40px; width: 40px; display: none;">
                                                                                        </div>
                                                                                            <label
                                                                                                for="editImageReplyData' . $replyData->id . '">

                                                                                                <div id="ContainerComplainReplyUpdate' . $replyData->id . '"
                                                                                                    style="width: 100px; height: auto;">
                                                                                                </div>
                                                                                                <i
                                                                                                    class="mdi mdi-image mdi-24px text-success"></i>
                                                                                                <input type="file"
                                                                                                    id="editImageReplyData' . $replyData->id . '"
                                                                                                    name="image"
                                                                                                    class="hidden sr-only imageInputVideoReplyEdit' . $replyData->id . '"
                                                                                                    hidden>
                                                                                            </label>
                                                                                            <input type="hidden"
                                                                                                id="commentId"
                                                                                                name="commentId"
                                                                                                value="' . $replyData->id . '">
                                                                                            <input type="hidden"
                                                                                                name="videoId"
                                                                                                value="' . $playVideo->id . '">
                                                                                            <button type="submit"
                                                                                                class="btn btn-primary btn-sm float-end">Post</button>
                                                                                        </div>
                                                                                       
                                                                                    </form>
                                                                                </div>
                                                                            
                                                                            </li>';
                            }

                            $data .=  '</ul>';
                        }

                        $data .= '</li>';
                    }
                    $data .=  '</ul>';
                }
            }
            $data .=   '</li>';
        }

        $data .= '</ul>

                                  </div>
                        </div>
                    </div>
                </div>';
        return response()->json($data);
    }

    public function videoCommentLoadVideo(Request $request)
    {
        $data = '';
        // // dd($request->all());
        $playVideo = Video::where('id', $request->videoId)->first();
        // $data .= '<h2 class="video_title" style="font-size: 16px">' . $playVideo->title . '</h2>';

        // if ($playVideo->video_type == 'vimeo') {
        //     $data .= '<div class="video-container">';
        //     $data .= '<span id="videoIdButton" style="display: none;">'. $playVideo->link .'</span>
        // </div>';
        // } else {
        //     $data .= '<div style="text-align: center;">
        //     <media-player title="Sprite Fight" src="youtube/' . $playVideo->link . '">
        //       <media-provider></media-provider>
        //       <media-plyr-layout></media-plyr-layout>
        //     </media-player>
        //   </div>';
        // }
                 

             $data .= '<media-player
                title="Sprite Fight" src="youtube/'. $playVideo->link .'" playsinline webkit-playsinline disableFullscreen><media-provider  playsInline>
                    <media-youtube-layout playsinline modestbranding="1" rel="0">
                    </media-youtube-layout>
                </media-provider>
                <media-plyr-layout thumbnails=""></media-plyr-layout>
               </media-player>';

        //       $data .= '<div style="width: 100% !important; height: 100% !important;">
        //     <media-player style="width: 100% !important; height: 100% !important;" title="Sprite Fight" src="youtube/' . $playVideo->link . '">
        //       <media-provider></media-provider>
        //       <media-plyr-layout></media-plyr-layout>
        //     </media-player>
        //   </div>';
        return response()->json($data);
    }

    public function videoPostCompress(Request $request)
    {



        // event(new ImageUploaded($request->file('image')));


        // Session::forget('videoPostsCompress');
        // exit();
        // $imagePathLink = Session::get('videoPostsCompress');
        // if ($imagePathLink != null) {
        //             unlink(base_path('public/img/' . $imagePathLink));
        //             Session::forget('videoPostsCompress');
        //         }

        //     $image = $request->image;
        //     $nameGen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();

        //     Session::put('videoPostsCompress', $nameGen);

        //     $manager = new ImageManager(new Driver());
        //     $img = $manager->read($image);
        //     $img->toJpeg(20)->save(base_path('public/img/' . $nameGen));


        // $imagePathLink = Session::get('videoPostsCompress');

        // if ($request->hasFile('image')) {
        //     // Store the uploaded image
        //     $image = $request->image;
        //     $manager = new ImageManager();
        //     $nameGen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
        //     $img = $manager->read($image);
        //     $img = $img->resize(null, null);

        //     $imagePathLink = Session::get('videoPostsCompress');

        //     if ($imagePathLink != null) {

        //         unlink(base_path('public/img/' . $imagePathLink));

        //         Session::forget('videoPostsCompress');
        //     }

        //     $img->toJpeg(20)->save(base_path('public/img/' . $nameGen));

        //     Session::put('videoPostsCompress', $nameGen);

        //     $uploadedFile = $request->file('file');

        //     return response()->json($nameGen);

        // }

        return response()->json();
    }
}
