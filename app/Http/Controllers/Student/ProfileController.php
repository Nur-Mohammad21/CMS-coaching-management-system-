<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Mail\SendOtp;
use App\Models\ExtracurricularActivities;
use App\Models\User;
use App\Models\UserIp;
use App\Repositories\StudentIpRepository;
use App\Services\DeviceDetectionService;
use Carbon\Carbon;
use DeviceDetector\DeviceDetector;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class ProfileController extends Controller
{

    private $repository;
    protected $deviceDetectionService;

    public function __construct(StudentIpRepository $repository, DeviceDetectionService $deviceDetectionService)
    {
        $this->repository = $repository;
        $this->deviceDetectionService = $deviceDetectionService;
    }
    public function profile()
    {
        $title = "Profile";
        return view('frontend.v2.pages.student.profile.profile', compact('title'));
    }

    public function profileEdit($id)
    {
        $title = "Edit Profile Information";
        $user = User::findOrFail($id);

        $userActivities = User::with('extracurricularActivities')->where('id', $id)->get();

        //return view('backend.student.pages.profile.edit',compact('user'));
        return view('frontend.v2.pages.student.profile.edit', compact('title', 'user', 'userActivities'));
    }

    public function profileUpdate(Request $request, $id)
    {
        // dd($request->all());
        $validated = $request->validate([
            'name' => 'required',
        ]);

        $extracurricularActivities = $request->extracurricular_activities;
        if ($extracurricularActivities) {
            $userExtracurricularActivities = ExtracurricularActivities::where('user_id', $id)->get();
            if ($userExtracurricularActivities) {
                foreach ($userExtracurricularActivities as $userExtracurricularActivity) {
                    $userExtracurricularActivity->delete();
                }
                foreach ($extracurricularActivities as $extracurricularActivitie) {
                    $createUserActivity = new ExtracurricularActivities();
                    $createUserActivity->user_id = $id;
                    $createUserActivity->extracurricular_activities = $extracurricularActivitie;
                    $createUserActivity->save();
                }
            }
        }
        $user = User::findOrFail($id);
        if ($request->image) {
            $image = $request->image;
            $manager = new ImageManager(new Driver());
            $nameGen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            $img = $manager->read($image);
            $img = $img->resize(null, null);
            $img->toJpeg(20)->save(base_path('public/img/' . $nameGen));

            $saveUrl =  'img/' . $nameGen;

            if (isset($user->image)) {
                unlink($user->image);
            }

            $updateData = [
                'dob'   => $request->input('dob'),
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
                'house' => $request->input('house'),
                'post_office' => $request->input('post_office'),
                'national_id' => $request->input('national_id'),
                'thana' => $request->input('thana'),
                'district' => $request->input('district'),
                'institute' => $request->input('institute'),
            ];
        } else {

            $updateData = [
                'dob'   => $request->input('dob'),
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
                'house' => $request->input('house'),
                'post_office' => $request->input('post_office'),
                'national_id' => $request->input('national_id'),
                'thana' => $request->input('thana'),
                'district' => $request->input('district'),
                'institute' => $request->input('institute'),
                // 'image'=>uploadImage($request),
            ];
        }

        // if ($request->has('email')) {
        //     $updateData['email'] = $request->email;
        // }


        $user->update($updateData);


        toast('Profile Updated Successfully........ :)', 'success');
        // return redirect()->route('student.dashboard');
        return redirect()->back();
    }


    public function profileImageShow()
    {

        $userImage =  User::where('id', auth()->user()->id)->first();
        $data = ' <div id="editModal" class="modal fade"  style="display: none; margin: auto; text-align: center;">
       <div class="modal-dialog" id="edit-conftent"></div>
       <img src="' . asset($userImage->image) . '" width="70%" height="auto"/>
       </div>';

        return response()->json($data);
    }

    public function fileUpload(Request $request)
    {

        // dd($request->all());
        if ($request->hasFile('file')) {
            // Store the uploaded image
            $image = $request->file;
            $manager = new ImageManager(new Driver());
            $nameGen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            $img = $manager->read($image);
            $img = $img->resize(null, null);


            $imagePathLink = Session::get('imageLinkSession');

            if ($imagePathLink != null) {

                unlink(base_path('public/img/' . $imagePathLink));

                Session::forget('imageLinkSession');
            }

            $img->toJpeg(20)->save(base_path('public/img/' . $nameGen));

            Session::put('imageLinkSession', $nameGen);

            $uploadedFile = $request->file('file');

            // dd($uploadedFile);

            // $temporaryPath = $uploadedFile->store('temp', 'public');
            // dd(Session::get('imageLinkSession'));

            return response()->json($nameGen);


            // dd($img,$imagePath);

            // if ($oldImage) {
            //     Storage::disk('my_files')->delete($oldImage);
            // }

            // Open the uploaded image

        }
        // else {
        //     // If no new image is uploaded, keep the old image
        //     $imagePath = $oldImage;
        // }
    }

    public function sendEmailOtp()
    {
        $rand  = str_pad(mt_rand(0, 9999999999), 10, '0', STR_PAD_LEFT);
        $user = User::where('id', Auth::id())->first();
        if ($user->otp_send_at && $user->otp_send_at->diffInMinutes(Carbon::now()) < 60) {
        } else {

            $user->otp = $rand;
            $user->otp_send_at = Carbon::now();
            $user->save();
            $sendMail = [
                'name' => $user->name,
                'body' => $rand
            ];
            Mail::to($user->email)->send(new SendOtp($sendMail));
        }
    }

    public function verifyEmailOtp(Request $request)
    {
        $user = User::where('id', Auth::id())->first();
        if ($user->otp == $request->otp) {
            $user->email_verified_at = Carbon::now();
            $user->save();
            toast("Email Verification successful", 'success');
            return back();
        } else {
            toast("Wrong OTP please check your email and enter correct OTP", 'success');
            return back();
        }
    }


    public function checkEnroleMail(Request $request)
    {

        $studentEmailCheck = User::where('email', $request->checkEmail)->first();
        if ($studentEmailCheck) {

            $data = [
                'message' => '<small class="text-danger">This email has already been used. Please try another Email</small>',
                'disable' => '1'
            ];
        } else {
            $data = [
                'message' => '<small class="text-danger"></small>',
                'disable' => '2'
            ];
        }

        return response()->json($data);
    }

    // public function deviceVerification(Request $request){

    //     $checkVerifyCount = UserIp::where('user_id',Auth::id())->count();
    //     $UserDeviceLimitation  = Auth::user()->device_limitation;

    //     if($checkVerifyCount >= $UserDeviceLimitation){
    //         toast("You have already verified ${UserDeviceLimitation} devices", 'success');
    //         return redirect()->back();

    //     }

    //     $ipAddress = $request->ip();
    //     $locationData = Http::get("http://ipinfo.io/{$ipAddress}/json")->json();
    //     $userAgent = $request->header('User-Agent');

    //     $deviceData = $this->repository->studentPost($userAgent);
    //     $addUserIp = new UserIp();
    //     $addUserIp->user_id = Auth::id();
    //     $addUserIp->ip_address = $ipAddress;
    //     $addUserIp->location = json_encode($locationData);
    //     $addUserIp->devide_info =  json_encode($deviceData);
    //     $addUserIp->last_login =  Carbon::now();
    //     $addUserIp->save();
    //     toast("Your Device is Currently Verified", 'success');
    //     return redirect()->back();

    // }


    // public function deviceVerification(Request $request)
    // {
    //     $checkVerifyCount = UserIp::where('user_id', Auth::id())->count();
    //     $UserDeviceLimitation  = Auth::user()->device_limitation;

    //     if ($checkVerifyCount >= $UserDeviceLimitation) {
    //         toast("You have already verified ${UserDeviceLimitation} devices", 'success');
    //         return redirect()->back();
    //     }








    //     $ipAddress = $request->ip();


    //     $checkAlreadyExit = UserIp::where('ip_address',$ipAddress)->first();

    //     if($checkAlreadyExit){
    //         toast("You have already verified this devices", 'success');
    //         return redirect()->back();
    //     }

    //     $locationData = Http::get("http://ipinfo.io/{$ipAddress}/json")->json();
    //     $userAgent = $request->header('User-Agent');

    //     // Extract mobile model from User-Agent
    //     $deviceModel = $this->extractDeviceModel($userAgent);
    //     $devideInfo = $this->repository->studentPost($userAgent);
    //     $deviceData = [
    //         'device_model' => $deviceModel,
    //         'user_agent' => $userAgent
    //     ];

    //     $device_id = md5($ipAddress . $userAgent);

    //     $addUserIp = new UserIp();
    //     $addUserIp->user_id = Auth::id();
    //     $addUserIp->device_id = $device_id;
    //     $addUserIp->ip_address = $ipAddress;
    //     $addUserIp->location = json_encode($locationData);
    //     $addUserIp->devide_info = json_encode($devideInfo);
    //     $addUserIp->user_agent = json_encode($deviceData);
    //     $addUserIp->last_login = Carbon::now();
    //     $addUserIp->save();

    //     toast("Your Device is Currently Verified", 'success');
    //     return redirect()->back();
    // }

    public function deviceVerification(Request $request)
    {
        // dd($request->all());

        $checkVerifyCount = UserIp::where('user_id', Auth::id())->count();
        $UserDeviceLimitation  = Auth::user()->device_limitation;

        if ($checkVerifyCount >= $UserDeviceLimitation) {
            toast("You have already verified ${UserDeviceLimitation} devices", 'success');
            return redirect()->back();
        }

        $ipAddress = $request->ip();

        $checkAlreadyExit = UserIp::where('device_id', $ipAddress)->first();
        if ($checkAlreadyExit) {
            toast("You have already verified this device", 'success');
            return redirect()->back();
        }

        $locationData = Http::get("http://ipinfo.io/{$ipAddress}/json")->json();
        $userAgent = $request->header('User-Agent');


        // Detect if it's Edge or Chrome
        if (strpos($userAgent, 'Edg') !== false) {
            $browser = 'Microsoft Edge';
        } elseif (strpos($userAgent, 'Chrome') !== false) {
            $browser = 'Google Chrome';
        } else {
            $browser = 'Other';
        }

        // Extract mobile model from User-Agent
        // $deviceModel = $this->extractDeviceModel($userAgent);

        $deviceModel = $this->deviceDetectionService->getDeviceDetails();

        // dd($deviceModel);

        $devideInfo = $this->repository->studentPost($userAgent);

        $deviceData = [
            'device_model' => $deviceModel,
            'user_agent' => $userAgent,
            'browser' => $browser
        ];

        $userAgent = $request->header('User-Agent');
        $dd = new DeviceDetector($userAgent);
        $dd->parse();

        if ($dd->isMobile()) {


            $brand = $dd->getBrandName(); // e.g., "Samsung", "Apple"
            $model = $dd->getModel(); // e.g., "Galaxy S21", "iPhone 13"

            $deviceDataModel = [
                'device_model' => $model,
                'user_agent' => $userAgent,
                'brand' => $brand
            ];
        }
        //   Cookie::queue(Cookie::forget('device_id'));

        if ($request->hasCookie('deviceId')) {
            // Remove the cookie
            Cookie::queue(Cookie::forget('deviceId'));
        }
        Cookie::queue(Cookie::forget('deviceId'));

        $deviceId = substr(md5(uniqid($userAgent, true)), 0, 20);


        // **2️⃣ Generate a new unique device_id**
        do {
            $deviceId = substr(md5(uniqid($userAgent, true)), 0, 20);
        } while (UserIp::where('device_id', $deviceId)->exists()); // Ensure uniqueness

        // **3️⃣ Store device_id in a cookie (valid for 6 years)**
        Cookie::queue('deviceId', $deviceId, 60 * 24 * 365 * 6); // 6 years

        // $device_id = md5($userAgent);

        $addUserIp = new UserIp();
        $addUserIp->user_id = Auth::id();
        $addUserIp->device_id = $deviceId;
        $addUserIp->ip_address = $ipAddress;
        $addUserIp->location = json_encode($locationData);
        $addUserIp->devide_info = json_encode($devideInfo);
        // $addUserIp->user_model = json_encode($deviceDataModel);
        $addUserIp->user_agent = json_encode($deviceData);
        $addUserIp->last_login = Carbon::now();
        $addUserIp->save();

        toast("Your Device is Currently Verified", 'success');
        return redirect()->back();
    }

    /**
     * Extracts the mobile model from the User-Agent string using regex.
     */
    private function extractDeviceModel($userAgent)
    {
        // Check for iPhone models
        if (preg_match('/\((iPhone);.*?OS (\d+_\d+)/i', $userAgent, $matches)) {
            return $matches[1] . " (iOS " . str_replace('_', '.', $matches[2]) . ")";
        }

        // Check for iPad models
        if (preg_match('/\((iPad);.*?OS (\d+_\d+)/i', $userAgent, $matches)) {
            return $matches[1] . " (iOS " . str_replace('_', '.', $matches[2]) . ")";
        }

        // Check for Android devices
        if (preg_match('/\((?:Linux; Android \d+); ([^;]+) Build/i', $userAgent, $matches)) {
            return $matches[1]; // Extracted device model
        }

        // Check for Samsung devices (specific User-Agent format)
        if (preg_match('/(SM-\w+|GT-\w+|SCH-\w+)/i', $userAgent, $matches)) {
            return "Samsung " . $matches[1];
        }

        // Check for Xiaomi devices
        if (preg_match('/(Redmi|Mi|Poco)[^;]+/i', $userAgent, $matches)) {
            return $matches[0];
        }

        // Check for OnePlus devices
        if (preg_match('/(ONEPLUS\s[A-Za-z0-9]+)/i', $userAgent, $matches)) {
            return $matches[1];
        }

        // Check for Google Pixel devices
        if (preg_match('/(Pixel\s[^\s]+)/i', $userAgent, $matches)) {
            return $matches[1];
        }

        return "Unknown Device";
    }

    public function profileDevice()
    {

        $profileDevices = UserIp::where('user_id', Auth::user()->id)->get();

        return view('frontend.v2.pages.student.profile.mydevice', compact('profileDevices'));
    }
}
