<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Discount;
use App\Models\Enrole;
use App\Models\ExtracurricularActivities;
use App\Models\FBGroupAccessCode;
use App\Models\Payment;
use App\Models\User;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use Mockery\Exception;

class EnroleController extends Controller
{
    public function enrole($slug)
    {
        // return 'sss';

        $course = Course::where('slug', $slug)->first();
        if (auth()->check()) {
            if (auth()->user()->type == "super_admin" || auth()->user()->type == "admin") {
                toast("Admin don't buy any course", 'warning');
                return back();
            } else {
                $payablePrice = $course->full_course_fee;
                return view('frontend.v2.pages.course.proceed_payment', compact('course', 'payablePrice'));
            }
        } else {
            return view('frontend.v2.pages.course.enrole', compact('course'));
        }

        //return view('frontend.v2.pages.course.enrole');


        //        $coupon =  $request->input('coupon');
        //        $course = Course::findOrFail($request->input('course_id'));
        //        $cuponPrice = Discount::where('course_id',$course->id)->where('code',$coupon)->where('status','published')->first();
        //
        //
        //
        //
        //        if(auth()->check() ){
        //           if (auth()->user()->type == "super_admin" || auth()->user()->type == "admin"){
        //               toast("Admin don't buy any course",'warning');
        //               return back();
        //           }
        //           //Login True Here
        //            if ($coupon){
        //              if ($cuponPrice){
        //                  $payablePrice = ($course->full_course_fee - $cuponPrice->discount);
        //                  $cuponPrice = $cuponPrice->discount;
        //              }else{
        //                  toast("Invalid Coupon",'warning');
        //                  return back();
        //              }
        //            }else{
        //                $payablePrice = $course->full_course_fee;
        //                $cuponPrice = null;
        //            }
        //        }else{
        //            //Not Login Get Profile Info
        //            if ($coupon){
        //                if ($cuponPrice){
        //                    $payablePrice = ($course->full_course_fee - $cuponPrice->discount);
        //                    $cuponPrice = $cuponPrice->discount;
        //                }else{
        //                    toast("Invalid Coupon",'warning');
        //                    return back();
        //                }
        //            }else{
        //                $payablePrice = $course->full_course_fee;
        //                $cuponPrice = null;
        //            }
        //        }
        //
        //
        //        if ($coupon){
        //            if(!empty($cuponPrice)){
        //
        //            }else{
        //                toast('Your cupon code is invalide','warning');
        //                return back();
        //            }
        //        }else{
        //
        //        }
        //
        //        return $request;
        //
        //
        //
        //
        //
        //
        //
        //
        //
        //
        //
        //
        //
        //        if (auth()->user()){
        //            if (auth()->user()->type == 'super_admin' || auth()->user()->type == 'admin'){
        //                toast('Admin Don\'t Buy Any Course','warning');
        //                return  redirect()->back();
        //            }else{
        //                return view('frontend.v2.pages.course.proceed_payment',compact('course'));
        //            }
        //        }else{
        //            if ($coupon){
        //                $cuponPrice = Discount::where('course_id',$course->id)->where('code',$coupon)->where('status','published')->first();
        //                if ($cuponPrice){
        //                    $payablePrice = ($course->full_course_fee - $cuponPrice->discount);
        //                    session([
        //                        'cuponePrice'=>$cuponPrice->discount,
        //                        'payablePrice'=>$payablePrice,
        //                        'courseId'=>$course->id,
        //                    ],true);
        //                    return view('frontend.v2.pages.course.enrole',compact('course'));
        //                }else{
        //                    toast('Your cupon code is invalide','warning');
        //                    return back();
        //                }
        //            }else{
        //                session([
        //                    'payablePrice'=>$course->full_course_fee,
        //                    'courseId'=>$course->id,
        //                ]);
        //                return view('frontend.v2.pages.course.enrole',compact('course'));
        //            }
        //        }
    }

    public function storeEnrole(Request $request)
    {
        // return $request;
        // dd($request->all());
        // $this->validate($request,[
        //     'email'=>'required|email',
        //     'password'=>'required',
        //     'name'=>'required',
        //     'phone'=>['required','regex:/(^(\+8801|8801|01|008801))[1|3-9]{1}(\d){8}$/'],
        // ]);



        $this->validate($request, [
            'password' => 'required',
            'name' => 'required',
            'phone' => 'required',
            'email' => [
                'required',
                'email',
                function ($attribute, $value, $fail) {
                    if (User::where('email', $value)->count() > 0) {
                        $fail('This ' . $attribute . ' is already used.');
                    }
                },
            ],
        ]);



        if ($request->image) {

            $image = $request->image;
            $manager = new ImageManager(new Driver());
            $nameGen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            $img = $manager->read($image);
            $img = $img->resize(null, null);
            $img->toJpeg(20)->save(base_path('public/img/' . $nameGen));
            $saveUrl =  'img/' . $nameGen;
            $userInfo = [
                'email' => $request->input('email'),
                'dob'   => $request->input('dob'),
                'password' => $request->input('password'),
                'name' => $request->input('name'),
                'gender' => $request->input('gender'),
                'blood_group' => $request->input('blood_group'),
                'nationality' => $request->input('nationality'),
                'college' => $request->input('college'),
                'university' => $request->input('university'),
                'ambition' => $request->input('ambition'),
                'image' => $saveUrl,
                'phone' => $request->input('phone'),
                'others_phone' => $request->input('others_phone'),
                'father_name' => $request->input('father_name'),
                'mother_name' => $request->input('mother_name'),
                'thana' => $request->input('thana'),
                'district' => $request->input('district'),
                'institute' => $request->input('institute'),
            ];
        } else {

            $userInfo = [
                'email' => $request->input('email'),
                'dob'   => $request->input('dob'),
                'password' => $request->input('password'),
                'name' => $request->input('name'),
                'gender' => $request->input('gender'),
                'blood_group' => $request->input('blood_group'),
                'nationality' => $request->input('nationality'),
                'college' => $request->input('college'),
                'university' => $request->input('university'),
                'ambition' => $request->input('ambition'),
                'phone' => $request->input('phone'),
                'others_phone' => $request->input('others_phone'),
                'father_name' => $request->input('father_name'),
                'mother_name' => $request->input('mother_name'),
                'thana' => $request->input('thana'),
                'district' => $request->input('district'),
                'institute' => $request->input('institute'),
            ];
        }



        $extracurricularActivities = $request->extracurricular_activities;

        session(['userInfo' => $userInfo]);
        session(['extracurricularActivities' => $extracurricularActivities]);
        $course = Course::findOrFail($request->input('course_id'));
        $payablePrice = $course->full_course_fee;
        return view('frontend.v2.pages.course.proceed_payment', compact('course', 'payablePrice'));

        //
        //        $user = auth()->user();
        //        if ($user){
        //            if ($user->type == 'super_admin' || $user->type == 'admin' ){
        //                toast('Admin doesn\'t buy any course');
        //                return  redirect()->back();
        //            }
        //        }else{
        //             $this->validate($request,[
        //                'email'=>'required|string|email|max:255|unique:users',
        //                'password'=>'required',
        //                'name'=>'required|string|max:255',
        //                'phone'=>['required','regex:/(^(\+8801|8801|01|008801))[1|3-9]{1}(\d){8}$/'],
        //                'image'=>'image|mimes:jpg,jpeg,png,webp',
        //            ],[
        //                'phone'=>'Your Phone Number Must 11 Deist',
        //            ]);
        //
        //             $user =[
        //                 'email'=>$request->input('email'),
        //                 'password'=>$request->input('password'),
        //                 'name'=>$request->input('name'),
        //                 'phone'=>$request->input('phone'),
        //                 'others_phone'=>$request->input('others_phone'),
        //                 'father_name'=>$request->input('father_name'),
        //                 'mother_name'=>$request->input('mother_name'),
        //                 'thana'=>$request->input('thana'),
        //                 'district'=>$request->input('district'),
        //                 'institute'=>$request->input('institute'),
        //                 'image'=>$request,
        //             ];
        //        }
        //
        //        session()->put(['userInfo'=>$user]);
        // return view('frontend.v2.pages.course.proceed_payment',compact('course'));



    }

    public function paymentProceed(Request $request)
    {
        //    dd($request->all());
        if ($request->payableDiscuntAmount) {
            $paybleAmount = $request->payableDiscuntAmount;
        } else {
            $paybleAmount = $request->payableAmount;
        }

        $checkOldEmail = User::where('email', $request->email)->first();
        if (Auth::user()) {
            $user = auth()->user();
        } elseif ($checkOldEmail) {
            $user = User::where('email', $request->email)->first();
        } else {

            do {
                $uniqueId = "EN" . rand(1111111, 9999999);
            } while (User::where('unique_id', $uniqueId)->exists());

            $user = User::create([
                'type' => 'student',
                'unique_id' => $uniqueId,
                'ip_address' => $request->ip(),
                'email' => $request->email,
                'name' => $request->name,
                'phone' => $request->phone,
                'password' => Hash::make($request->password),
                'password_text' => $request->password,
                'image' => $userInfo['image'] ?? null, // Use null coalescing operator
            ]);
        }

        $checkAlreadyEnrole = Enrole::where('user_id', $user->id)->where('course_id', $request->course_id)->first();
        if ($checkAlreadyEnrole) {
            toast('You Already Submitted Enrollment Request', 'error');
            return redirect()->back();
        } else {
            $payment = Payment::create([
                'unique_id' => 'Or-P-' . date('s') . rand(11111, 99999),
                'user_id' => $user->id,
                'course_id' => $request->input('course_id'),
                'method' => $request->input('method'),
                'number' => $request->input('number'),
                'transition_id' => $request->input('transition_id'),
                'date' => $request->input('date'),
                'amount' => $paybleAmount,
                'offer' => $request->input('offer'),
                'coupon' => $request->input('coupon'),
                'coupon_id' => $request->input('coupon_id'),
                'discount' => $request->input('discount'),
                'status' => 'pending',
            ]);


            $enrole = Enrole::create([
                'unique_id' => 'Or-E-' . date('s') . rand(11111, 99999),
                'user_id' => $user->id,
                'course_id' => $request->input('course_id'),
                'payment_id' => $payment->id,
                'status' => 'pending',
            ]);

            FBGroupAccessCode::create([
                'enrole_id' => $enrole->id,
                'user_id' => $user->id,
                'course_id' => $request->input('course_id'),
                'code' => $user->phone . Str::lower(Str::random(10)),
            ]);

            if ($checkOldEmail) {
                toast('You Submitted Enrollment Request Please Login Now', 'error');
                return redirect()->back();
            } else {
                if ($user) {
                    Auth::login($user);
                }
                return redirect()->route('student.dashboard');
            }
        }
    }

    public function applyCupon(Request $request)
    {
        //return $request;

        $course = Course::findOrFail($request->input('course_id'));


        $coupon = Discount::where('course_id', $request->input('course_id'))->where('code', $request->input('coupon'))->first();

        $payablePrice = ($course->full_course_fee - $coupon->discount);

        $course = Course::findOrFail($request->input('course_id'));
        return view('frontend.v2.pages.course.proceed_payment', compact('course', 'payablePrice'));
    }

    public function completeEnrole($id = null)
    {
        if (auth()->id()) {
            $user = User::with(['courses'])->findOrFail(auth()->id());
            $enrole = Enrole::with(['course', 'payment'])->where('user_id', $user->id)->first();
            return view('frontend.pages.enrole.enrole_complete', compact('user', 'enrole'));
        } else {
            auth()->logout();
            toast('Access Denied', 'error');
            return redirect()->route('frontend.home');
        }
    }

    public function checkEnroleMail(Request $request)
    {

        // dd($request->all());

        $studentEmailCheck = User::where('email', $request->checkEmail)->first();
        if ($studentEmailCheck) {
            $studentEnroleCheck = Enrole::where('user_id', $studentEmailCheck->id)->where('course_id', $request->courseId)->first();
        }

        if ($studentEmailCheck && $studentEnroleCheck) {

            $data = [
                'message' => '<small class="text-danger">This email has already been used for this Course. Please try another Email</small>',
                'disable' => '1'
            ];
        } elseif ($studentEmailCheck) {
            $data = [
                'message' => '<small class="text-danger">This email has already been used in another course. Your original password will remain the same for this course.. </small>',
                'disable' => '2'
            ];
        } else {
            $data = [
                'message' => '<small class="text-danger"></small>',
                'disable' => '3'
            ];
        }

        return response()->json($data);
    }

    public function checkCoupon(Request $request)
    {

        $course = Course::where('id', $request->courseId)->first();
        $couponCodecheck = Discount::where('code', $request->input('coupon'))->first();

        if (isset($couponCodecheck)) {
            $couponOnCourse = Discount::where('id', $couponCodecheck->id)
                ->where('course_id', $course->id)
                ->first();

            $couponForAll = Discount::where('id', $couponCodecheck->id)
                ->whereNull('course_id')
                ->first();
            $checkCouponUse = Payment::where('coupon_id', $couponCodecheck->id)->count();

            if ($couponOnCourse || $couponForAll) {
                $validCoupon = $couponOnCourse ? $couponOnCourse : $couponForAll;
                if ($checkCouponUse >= $validCoupon->usage_limit) {
                    $data = [
                        'message' => '<div class="bg-danger"><h5 class="p-3 text-white">This coupon has reached its usage limit. Please try using a different coupon..</h5></div>',
                        'info' => ' <h4>Course Fee : ' . $course->full_course_fee . '</h4>
                    <h4>Payable Amount : ' . $course->full_course_fee . '</h4>',
                        'discount' => '  <input type="hidden" name="payableAmount" value="' . $course->full_course_fee . '">',
                    ];
                } else {
                    $payablePrice = ($course->full_course_fee - $validCoupon->discount);
                    $data = [
                        'message' => '<div class="bg-success"><h5 class="p-3 text-white">Congratulation, You have received ' . $validCoupon->discount . ' taka discount .</h5></div>',
                        'info' => ' <h4>Original Course Fee : ' . $course->full_course_fee . '</h4>
                                    <h4 class="text-danger text-decoration-line-through">Coupon Discount : ' . $validCoupon->discount . '</h4>
                                        <h3 class="text-primary">Payable Amount : ' . $payablePrice . '</h3>',
                        'discount' => '  <input type="hidden" name="payableDiscuntAmount" value="' . $payablePrice . '"> 
                    <input type="hidden" name="offer" value="' . $validCoupon->title . '"> 
                    <input type="hidden" name="coupon" value="' .  $validCoupon->code  . '"> 
                    <input type="hidden" name="coupon_id" value="' .  $validCoupon->id  . '"> 
                    <input type="hidden" name="discount" value="' .  $validCoupon->discount  . '">',
                    ];
                }
            } else {

                $data = [
                    'message' => '<div class="bg-danger"><h5 class="p-3 text-white">Invaild Coupon. .</h5></div>',
                    'info' => ' <h4>Course Fee : ' . $course->full_course_fee . '</h4>
                                    <h4>Payable Amount : ' . $course->full_course_fee . '</h4>',
                    'discount' => '  <input type="hidden" name="payableAmount" value="' . $course->full_course_fee . '">',
                ];
            }
        } else {

            $data = [
                'message' => '<div class="bg-danger"><h5 class="p-3 text-white">Invaild Coupon. .</h5></div>',
                'info' => ' <h4>Course Fee : ' . $course->full_course_fee . '</h4>
                                <h4>Payable Amount : ' . $course->full_course_fee . '</h4>',
                'discount' => '  <input type="hidden" name="payableAmount" value="' . $course->full_course_fee . '">',
            ];
        }
        return response()->json($data);
    }

     
    public function freeVideoLoad(Request $request){
            
        $videoLink = Video::where('id',$request->videoId)->first();

         $data = '<media-player title="Sprite Fight" src="youtube/'. $videoLink->link .'">
                <media-provider></media-provider>
                <media-plyr-layout></media-plyr-layout>
            </media-player>';
        return response()->json($data);

    }

}
