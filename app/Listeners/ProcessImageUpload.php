<?php

namespace App\Listeners;

use App\Events\ImageUploaded;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Session;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class ProcessImageUpload
{
    /**
     * Create the event listener.
     */
    // public function __construct()
    // {
    //     //
    // }

    /**
     * Handle the event.
     */
    public function handle(ImageUploaded $event): void
    {
        // dd($event);
        $imagePathLink = Session::get('videoPostsCompress');
        if ($imagePathLink != null) {
            File::delete(base_path('public/img/' . $imagePathLink));
            Session::forget('videoPostsCompress');
        }
        // $image = $event->image;
        // $nameGen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
        // Session::put('videoPostsCompress', $nameGen);
        // $manager = new ImageManager(new Driver());
        // $img = $manager->read($image);
        // $img->toJpeg(20)->save(base_path('public/img/' . $nameGen));

        $imagePathLink = Session::get('videoPostsCompress');
        if ($imagePathLink != null) {
            File::delete(base_path('public/img/' . $imagePathLink));
            Session::forget('videoPostsCompress');
        }

        // Get the temporary image path from the event
        $imagePath = $event->temporaryPath;

        // Generate a unique name for the new compressed image
        $nameGen = hexdec(uniqid()) . '.jpg';
        Session::put('videoPostsCompress', $nameGen);

        // Process and compress the image
        $manager = new ImageManager(new Driver());
        $img = $manager->read($imagePath);
        $img->toJpeg(20)->save(base_path('public/img/' . $nameGen));

        // Optionally, delete the temporary file after processing
        File::delete($imagePath);
    }
}
