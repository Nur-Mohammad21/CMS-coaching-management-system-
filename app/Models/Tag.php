<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    use HasFactory;
    protected $table='tags';
    protected $guarded=['id'];


    public function publishedCourse()
    {
        return $this->hasMany(Course::class)->where('status',true);
    }
}
