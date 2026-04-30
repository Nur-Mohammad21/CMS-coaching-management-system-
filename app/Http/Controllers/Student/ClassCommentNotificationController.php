<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Course;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ClassCommentNotificationController extends Controller
{
    public function index()
    {
        $title = "Class Comment Notification";
        $courses = Course::with(['videos.adminSeeComments'])->where('user_id',auth()->id())->where('id',stdCourseId())->get(['id','title']);
        $playVideo = Comment::where('user_id',auth()->id())
                ->where('course_id',stdCourseId())
                ->where('commentable_type', 'App\Models\Video')
                ->get();
       
        return view('frontend.v2.pages.student.class-comment-notification.all_notification',compact('title','courses','playVideo'));
    }

    public function read($id)
    {
        $comment = Comment::findOrFail($id);
        $comment->update([
            'read_at'=>1,           
        ]);
        return view('frontend.v2.pages.student.class-comment-notification.notification_details',compact('comment'));
    }
}
