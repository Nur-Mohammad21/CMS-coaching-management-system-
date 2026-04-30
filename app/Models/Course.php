<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Scout\Searchable;

class Course extends Model
{
    use HasFactory, Searchable;
    protected $table = 'courses';
    protected $guarded = ['id'];

    public function tag()
    {
        return $this->belongsTo(Tag::class);
    }
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function teachers()
    {
        return $this->belongsToMany(Teacher::class);
    }

    public function courseDetails()
    {
        return $this->hasOne(CourseDetails::class);
    }

    public function chapters()
    {
        return $this->hasMany(CourseChapter::class);
    }

    public function liveVideos()
    {
        return $this->hasMany(LiveVideo::class);
    }

    public function videos()
    {
        return $this->hasMany(Video::class);
    }

    public function unreadComments()
    {
        return $this->hasMany(Comment::class)->where('is_active', 1)->where('commentable_type', 'App\Models\Video');
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function exams()
    {
        return $this->hasMany(ChapterExam::class);
    }

    public function courseEnrole()
    {
        return $this->hasMany(Enrole::class);
    }

    public function enrole()
    {
        return $this->belongsTo(Enrole::class);
    }

    public function pdfs()
    {
        return $this->hasMany(Pdf::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'enroles')->withPivot('id', 'is_suspend', 'is_post_approval');
    }

    public function discounts()
    {
        return $this->hasMany(Discount::class);
    }

    public function courseFeatureds()
    {
        return $this->hasMany(CourseFeture::class);
    }

    public function studentExam()
    {
        return $this->hasMany(StudentExam::class);
    }

    public function userVideos()
    {
        return $this->hasMany(UserVideo::class, 'course_id');
    }

    public function fbAccessCode()
    {
        return $this->hasMany(FBGroupAccessCode::class);
    }

    public function payment()
    {
        return $this->hasMany(Payment::class);
    }
    public function toSearchableArray()
    {
        return [
            'title' => $this->title,
        ];
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}
