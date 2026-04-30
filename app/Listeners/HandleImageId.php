<?php

namespace App\Listeners;

use App\Events\ImageId;

use App\Http\Controllers\Student\VideoController;
use App\Models\Comment;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class HandleImageId
{
    
    /**
     * Handle the event.
     */
    public function handle(ImageId  $event): void
    {      
        // $controller = App::make(VideoController::class);
        // $controller->videoPostCompress();
    
        $updateComment = Comment::where('id',$event->dataId)->first();
        $updateComment->image = Session::get('videoPostsCompress');
        $updateComment->save();
        Session::forget('videoPostsCompress');
    }
}
