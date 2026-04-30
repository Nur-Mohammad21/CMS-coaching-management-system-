<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserIp extends Model
{
    use HasFactory; 
    protected $guarded=['id'];
    protected $casts = [
        'last_login' => 'datetime', // Replace 'your_date_field' with your actual field name
    ];
}
