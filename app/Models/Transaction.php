<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'payment_mobile',
        'payment_amount',
        'transaction_id',
        'due_amount',
    ];

    // Relationship with Admission
    public function student()
    {
        return $this->belongsTo(Admission::class, 'student_id');
    }
}
