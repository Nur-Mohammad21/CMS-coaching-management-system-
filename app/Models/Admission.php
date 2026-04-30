<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Admission extends Model
{
    use HasFactory;

    protected $fillable = [
        'branchName',
        'fullNameInEnglish',
        'fullNameInBangla',
        'dob',
        'fatherName',
        'motherName',
        'presentAddress',
        'permanentAddress',
        'contactNumHome',
        'contactNumCell',
        'course_name',
        'institution',
        'board',
        'group',
        'gpaWithoutFourSub',
        'gpaWithFourSub',
        'referance',
        'student_signature',
        'gurdian_signature',
        'authority_signature',
        'total_course_fee',
        'is_approve',
    ];

    public function transactions()
{
    return $this->hasMany(Transaction::class, 'student_id');
}


}
