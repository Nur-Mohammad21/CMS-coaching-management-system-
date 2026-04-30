<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PostProfileController extends Controller
{






















    
    function calculateTotalComments($comment) {
        $total = $comment->count();
        if ($comment->replayComments != null && $comment->replayComments->isNotEmpty()) {
            foreach ($comment->replayComments as $reply) {
                $total += $this->calculateTotalComments($reply);
            }
        }
        return $total;
    }
}
