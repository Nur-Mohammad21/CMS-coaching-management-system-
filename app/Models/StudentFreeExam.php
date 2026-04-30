<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentFreeExam extends Model
{
    use HasFactory;
    protected $guarded=['id'];
    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }
    public function studentExamQuestions()
    {
        return $this->hasMany(StudentExamQuestionFree::class,'student_exam_id_free');
    }
    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
