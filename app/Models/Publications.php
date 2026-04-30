<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Publications extends Model
{
    use HasFactory;
    
    protected $table = 'publications'; 

    protected $fillable = ['name', 'file_path'];
}
