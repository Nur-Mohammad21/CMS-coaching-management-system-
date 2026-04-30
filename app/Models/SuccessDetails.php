<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuccessDetails extends Model
{
    use HasFactory;
     protected $fillable = [
        'id',
        'name',
        'position',
        'department',
        'college',
        'image',
    ];
}
