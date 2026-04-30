<?php

use App\Models\CourseFeture;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Models\BusinessSetting;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Str;

if (!function_exists('courseImage')) {
    function courseImage($request, $oldImage = null)
    {
        if ($request->hasFile('course_image')) {
            $imagePath = $request->file('course_image')->store('/images', ['disk' => 'my_files']);
            if ($oldImage) {
                Storage::disk('my_files')->delete($oldImage);
            }
        } else {
            $imagePath = $oldImage;
        }

        return $imagePath;
    }
}



if (!function_exists('socialImage')) {
    function socialImage($request, $oldImage = null)
    {
        if ($request->hasFile('social_image')) {
            $imagePath = $request->file('social_image')->store('/images', ['disk' => 'my_files']);
            if ($oldImage) {
                Storage::disk('my_files')->delete($oldImage);
            }
        } else {
            $imagePath = $oldImage;
        }

        return $imagePath;
    }
}

// Old Code   Start 
// if (!function_exists('uploadImage')) {
//     function uploadImage($request, $oldImage = null)
//     {
// //        if (empty($request->image)){
// //            return null;
// //        }

//         if ($request->hasFile('image')) {
//             $imagePath = $request->file('image')->store('/images', ['disk' => 'my_files']);
//             if ($oldImage) {
//                 Storage::disk('my_files')->delete($oldImage);
//             }
//         } else {
//             $imagePath = $oldImage;
//         }
//         return $imagePath;
//     }
// }


//Old Code End  

//New Code Start  


if (!function_exists('uploadImage')) {

    function uploadImage($request, $oldImage = null)
    {
        // Check if a file has been uploaded
        if ($request->hasFile('image')) {
            // Store the uploaded image
            $image = $request->image;

            $manager = new ImageManager(new Driver());
            $nameGen = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
            $img = $manager->read($image);
            $img = $img->resize(null,null);

            
            // $img->toJpeg(20)->save(base_path('public/img/'.$nameGen));
            $img->toJpeg(20)->save(base_path('img/'.$nameGen));
                 
           
            // $imagePath = $request->file('image')->store('/images', ['disk' => 'my_files']);
                 $imagePath = 'img/' . $nameGen;

            // dd($img,$imagePath);
            
            if ($oldImage) {
                Storage::disk('my_files')->delete($oldImage);
            }

            // Open the uploaded image

        } else {
            // If no new image is uploaded, keep the old image
            $imagePath = $oldImage;
        }

        return $imagePath;
    }
}


//New Code End

if (!function_exists('questionImage')) {
    function questionImage($image, $oldImage = null)
    {
        if (!empty($image)) {
            $imagePath = $image->store('/images', ['disk' => 'my_files']);
            if ($oldImage) {
                Storage::disk('my_files')->delete($oldImage);
            }
        } else {
            $imagePath = $oldImage ?? null;
        }
        return $imagePath;
    }
}


if (!function_exists('deleteImage')) {
    function deleteImage($image)
    {
        Storage::disk('my_files')->delete($image);
        return true;
    }
}

function uploadPdf($request = null){
    if ($request){
        return $request->store('/pdfs', ['disk' =>'my_files']);
    }
}


function courseId(){
    $user = Auth::user();

    if (!empty($user->selected_course_id)){
        return $user->selected_course_id;
    }else{
        return  null;
    }
}

function getCourseFeatured($key=null){
    if ($key){
        return CourseFeture::where('course_id', courseId())->where('key', $key)->first('value')?->value;
    }
    return false;
}

function getCFeturedStudent($courseId= null, $key=null){
    if ($courseId && $key){
        return CourseFeture::where('course_id', $courseId)->where('key', $key)->first('value')?->value;
    }
    return false;
}

function stdCourseId(){
    if (Auth::user()->selected_course_id){
        return Auth::user()->selected_course_id;
    }else{
        return  null;
    }
}

function defaultImage(){
    return asset(config('filesystems.noimage'));
}


function defaultImageAdmin(){
    return asset(config('filesystems.noimageadmin'));
}

if (!function_exists('defPdf')) {
    function defPdf()
    {
        return asset('pdfs/default.pdf');
    }
}

if (!function_exists('discournPrice')) {
    function discournPrice($request){
        return ($request->input('regular_course_fee')) - ($request->input('discount_fee') ?? 0);
    }
}

if (!function_exists('get_setting')) {
    function get_setting($key, $default = null)
    {
        $setting = BusinessSetting::where('type', $key)->first();
        return $setting == null ? $default : $setting->value;
    }
}

if (!function_exists('auth_roles')) {
    function auth_roles(){
        $roles = ['admin','author'];

        return $roles;
    }
}
if (!function_exists('all_roles')) {
    function all_roles(){
        $roles = ['basic','admin','user','student','author','professional','subscriber'];

        return $roles;
    }
}

if (!function_exists('createCheckBoxSetting')){
    function createCheckBoxSetting($request = null){
        foreach ($request->types as $key => $value){
            $business_settings = BusinessSetting::where('type', $value)->first();
            if ($business_settings){
                $business_settings->value = $request->filled($value);
                $business_settings->save();
            }else{
                $business_settings = new BusinessSetting();
                $business_settings->type = $value;
                $business_settings->value = $request->filled($value);
                $business_settings->save();
            }
        }

        return true;
    }
}
if (!function_exists('generateRandomPassword')){
    function generateRandomPassword($length = 12) {
        $characters = 'abclmndefghijkopqPQRSrst678uvw#$%^&*zABCDE0123LMNOTFGH()xyIJKU5VWXYZ49!@';
        $password = '';

        for ($i = 0; $i < $length; $i++) {
            $password .= str::random(1, $characters);
        }
        return $password;
    }
}

if (!function_exists('invalidPermission')){
    function invalidPermission($permission = null){
        if (! auth()->user()->can($permission)){
            toast('Sorry Your Request Is Invalid - 403','error');
            return true;
        }
    }
}

if (!function_exists('defaultUserImage')){
    function defaultUserImage($permission = null){
       return asset('frontend/images/avatar/profileavater.png');
    }
    
}


