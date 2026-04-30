<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Comment extends Model
{
    use HasFactory;
   
    protected $guarded = ['id'];
    protected $table = 'comments';
    public function commentable()
    {
        return $this->morphTo();
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function replayComments()
    {
        return $this->hasMany(Comment::class, 'comment_id');
    }

    public function adminSeeReplay()
    {
        return $this->hasMany(Comment::class, 'comment_id')->where('is_active', true);
    }


    public function parent()
    {
        return $this->belongsTo(Comment::class, 'commentable_id');
    }

    public function children()
    {
        return $this->hasMany(Comment::class, 'commentable_id');
    }

    public function postImage()
    {
        return $this->hasMany(PostImage::class);
    }

    public function like()
    {
        return $this->hasMany(LikeCount::class);
    }

    protected $casts = [
        'post_time' => 'datetime',
    ];
  

    public function communityChildren()
    {
        return $this->hasMany(Comment::class, 'comment_id');
    }

    // Recursive method to count all nested children
    public function getAllChildrenCount()
    {
        $children = $this->communityChildren; // Direct children
        $count = $children->count(); // Count direct children

        // Recursively count nested children
        foreach ($children as $child) {
            $count += $child->getAllChildrenCount();
        }

        return $count;
    }
   
}
