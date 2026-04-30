<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChapterExam extends Model
{
    use HasFactory;
    protected $table = "chapter_exams";
    protected $guarded =['id'];

    public function chapter()
    {
        return $this->belongsTo(CourseChapter::class);
    }

    public function exam()
    {
        return $this->hasOne(Exam::class,'id','exam_id');
    }


}
