<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class CompressImage extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:compress-image';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */

     public function __construct()
    {
        parent::__construct();
    }



    public function handle()
    {
        $request = new Request();

        $imagePathLink = Session::get('videoPostsCompress');
        if ($imagePathLink != null) {
            unlink(base_path('public/img/' . $imagePathLink));
            Session::forget('videoPostsCompress');
        }

        $image = $request->image; // You'll need to handle this part; how the image is fetched
        if($image){
        $nameGen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
       
        Session::put('videoPostsCompress', $nameGen);

        $manager = new ImageManager(new Driver());
        $img = $manager->read($image);
        $img->toJpeg(20)->save(base_path('public/img/' . $nameGen));

        $this->info('Image compressed and saved successfully.');
         }
    }
}
