<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FreeClass extends Model
{
    use HasFactory;
    protected $guarded=['id'];

    public function video()
    {
        return $this->hasMany(FreeVideo::class);
    }
}
