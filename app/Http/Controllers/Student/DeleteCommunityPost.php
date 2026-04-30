<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\LikeCount;
use App\Models\PostImage;
use App\Models\User;
use App\Repositories\StudentPostRepository;
use App\Models\UserFollow;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DeleteCommunityPost extends Controller
{
    private $repository;
    public function __construct(StudentPostRepository $repository)
    {
        $this->repository = $repository;
    }
    public function myPostDeletePost($id)
    {
        $comment = Comment::findOrFail($id);
        $this->deleteCommentAndChildren($comment);
        $title = "All Post";
        $comments = Comment::whereNull('comment_id')
            ->orderBy('id', 'DESC')
            ->where('is_share', 0)
            ->where('commentable_type', 'App\Models\Post')
            ->with('postImage', 'like', 'replayComments.replayComments')
            ->get();
        $user = User::where('id', Auth::id())->first();
        $data = $this->repository->studentPost($comments);
        return response()->json($data);
    }

    private function deleteCommentAndChildren($comment)
    {
        // Delete all associated images
        $this->deleteCommentImages($comment->id);
        // Delete associated likes
        LikeCount::where('comment_id', $comment->id)->delete();
        // Get all child comments
        $subComments = Comment::where('comment_id', $comment->id)->get();
        // Recursively delete each child comment
        foreach ($subComments as $subComment) {
            $this->deleteCommentAndChildren($subComment);
        }

        // Delete the comment itself
        if (isset($comment->image)) {
            $imagePath = public_path('img/' . $comment->image);
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }

        $comment->delete();
    }

    private function deleteCommentImages($commentId)
    {
        $images = PostImage::where('comment_id', $commentId)->get();
        foreach ($images as $image) {
            $imagePath = public_path('img/' . $image->image);
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
            $image->delete();
        }
    }
}
