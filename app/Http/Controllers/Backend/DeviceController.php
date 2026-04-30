<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserIp;
use Illuminate\Http\Request;

class DeviceController extends Controller
{
    public function diviceControll()
    {
        $title = 'Student Device Control';
        return view('backend.admin.pages.device.index', compact('title'));
    }

    public function checkDiviceEmail(Request $request)
    {
        $checkEmail = User::where('email', $request->email)->first();
        if ($checkEmail) {
            $deviceChecks = UserIp::where('user_id', $checkEmail->id)->get();

            $allUserDevice = '';

            if (!$deviceChecks->isEmpty()) {

                foreach ($deviceChecks as $key => $ipInfo) {
                    // dd($deviceCheck);
                    $deviceCheckName = json_decode($ipInfo);

                    $decodedData = json_decode($deviceCheckName->devide_info);
                    $decodedLocation = json_decode($deviceCheckName->location);


                    $deviceInfo = json_decode($ipInfo->devide_info, true); // Decode as an associative array
                    $userAgent = json_decode($ipInfo->user_agent, true); // Decode as an associative array
                    $locationInfo = json_decode($ipInfo->location, true); // Decode as an associative array
                    $browser = $deviceInfo['browser'] ?? 'Unknown Browser';
                    $city = $locationInfo['city'] ?? 'Unknown Browser';
                    $loc = $locationInfo['loc'] ?? 'Unknown Browser';
                    $country = $locationInfo['country'] ?? 'Unknown Browser';


                    // dd($decodedData);
                    $allUserDevice .= '<div class="col-md-4">
                                 <div class="card" >
                                 <div class="card-body">';

                    if (isset($decodedLocation->city)) {
                        $allUserDevice .= ' <p class="card-text mb-2">
                                    Ip : ' . $ipInfo->ip_address . '<br>
                                    Platform : ' . $deviceInfo['platform'] . '<br>
                                    <span class="fw-bold"> Browser :' . $decodedData->browser . '</span><br>
                                      <span class="fw-bold"> Device Model : ' . $userAgent['device_model'] ?? null . '</span>
                                      <span class="fw-bold"> Device Model : ' . $userAgent['device_model'] ?? null . '</span>
                                    <small class="text-muted">' . $decodedLocation->city . ', ' . $decodedLocation->country . '</small>
                                </p>';

                        $allUserDevice .= ' <div class="mb-2">
                                    <strong>Recent Activity</strong><br>
                                    <span class="text-muted">' . $decodedLocation->city . ', ' . $decodedLocation->country . ' - ' . $ipInfo->last_login->diffForhumans() . '</span> <br> <br>
                                    <span class="fw-bold"> Postal Code :  ' . $locationInfo['postal'] . '</span><br>
                                </div>

                                <div class="mb-2">
                                    <strong>Internet Use</strong><br>
                                    <span class="text-muted">' . $decodedLocation->org . '</span>
                                </div>
                               
                                <div class="mb-2">
                                    <strong>Browsers, Apps, and Services</strong><br>
                                    <span class="text-muted">' . $decodedData->browser . '</span><br>

                                </div>
                                <div>
                                    <span class="text-muted"> <a href="https://www.google.com/maps?q=' . $decodedLocation->loc . '" target="_blank"> <img style="height: 50px; width: auto;" src="' . asset('images/icon/map.png') . '" /> </a> </span><br>
                                </div>';
                                 $allUserDevice .= ' <div class="text-right" style="text-align: right;">
                                                        <a onclick="deleteDevice('.$ipInfo->id.')" class="btn btn-sm btn-danger">Delete</a>
                                                            <form action="'.route('admin.divice.delete').'" id="device-form-'.$ipInfo->id.'" method="post" class="d-none">
                                                               '.csrf_field().'
                                                               <input type="hidden" name="deviveId" value="'.$ipInfo->id.'">
                                                            </form>
                                  </div>';
                    }

                    $allUserDevice .= '</div> </div></div>';
                }
            } else {

                $allUserDevice .= '<h2 class="text-center text-primary">No device are verified in this user</h2>';
            }

            $data = [
                'deviceInfo' => '' . $allUserDevice . '',
                'info' => '<div class="col-md-4">
                            <div class="card">

                                <div class="card-body">
                                    <!-- Header Section -->
                                    <p class="card-title d-flex align-items-center mb-3">
                                        <span>Name : ' . $checkEmail->name . '</span>
                                    </p>
                                    <p class="card-title d-flex align-items-center mb-3">
                                        <span>Email : ' . $checkEmail->email . '</span>
                                    </p>
                                    <p class="card-title d-flex align-items-center mb-3">
                                        <span>Phone : ' . $checkEmail->phone . '</span>
                                    </p>
                                    <p class="card-title d-flex align-items-center mb-3">
                                        <span>Permission Device : ' . $checkEmail->device_limitation . '</span>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <form action="' . route('admin.add.divice.limit') . '" method="post" id="deviceLimitation">
                            ' . csrf_field() . '
                            <div class="card-body">
                                <div class="mb-2">
                                    <label for="name">Device Limit</label>
                                    <input type="number" class="form-control" id="name" name="device_limitation" value="" placeholder="Input Your Device Limit" required>
                                </div>
                                <input type="hidden" name="user_id" value="' . $checkEmail->id . '">
                                <div class="row">
                                    <button class="btn btn-lg btn-success float-end text-white">Add</button>
                                </div>
                            </div>
                        </form>',
                'discount' => '<p>asdfsdf  g</p>',
            ];
        } else {
            $data = [
                'deviceInfo' => '<h1 class="text-center">No Device Found</h1>',
                'info' => '<h1 class="text-center">No Student Found</h1>',
                'discount' => 'No Discount Found',
            ];
        }

        return response()->json($data);
    }

    public function addDiviceLimit(Request $request)
    {

        $user = User::findorFail($request->user_id);
        $user->device_limitation = $request->device_limitation;
        $user->save();

        $checkEmail = User::where('id', $request->user_id)->first();
        if ($checkEmail) {
            $deviceChecks = UserIp::where('user_id', $checkEmail->id)->get();

            $allUserDevice = '';

            if (!$deviceChecks->isEmpty()) {

                foreach ($deviceChecks as $key => $deviceCheck) {
                    // dd($deviceCheck);
                    $deviceCheckName = json_decode($deviceCheck);

                    $decodedData = json_decode($deviceCheckName->devide_info);
                    $allUserDevice .= '<div class="col-md-4">
                                 <div class="card" >
                                 <div class="card-body">
                                <!-- Header Section -->
                                <h5 class="card-title d-flex align-items-center mb-3">
                                    <span>' . $decodedData->platform . '</span>
                                </h5>
                                <p class="card-text mb-4">
                                    Ip : ' . $deviceCheck->ip_address . '<br>
                                    <small class="text-muted">Dhaka, Bangladesh</small>
                                </p>

                                <!-- Recent Activity -->
                                <div class="mb-3">
                                    <strong>Recent Activity</strong><br>
                                    <span class="text-muted">Dhaka, Bangladesh - 3 minutes ago</span>
                                </div>
                                <!-- Browser, Apps, and Services -->
                                <div class="mb-3">
                                    <strong>Browsers, Apps, and Services</strong><br>
                                    <span class="text-muted">' . $decodedData->browser . '</span><br>

                                </div>
                                <div>
                                    <strong>Location</strong><br>
                                    <span class="text-muted">Google Map</span><br>

                                </div>
                            </div> </div></div>';
                }
            } else {

                $allUserDevice .= '<h2 class="text-center text-primary">No device are verified in this user</h2>';
            }

            $data = [
                'deviceInfo' => '' . $allUserDevice . '',
                'info' => '<div class="col-md-4">
                            <div class="card">

                                <div class="card-body">
                                    <!-- Header Section -->
                                    <p class="card-title d-flex align-items-center mb-3">
                                        <span>Name : ' . $checkEmail->name . '</span>
                                    </p>
                                    <p class="card-title d-flex align-items-center mb-3">
                                        <span>Email : ' . $checkEmail->email . '</span>
                                    </p>
                                    <p class="card-title d-flex align-items-center mb-3">
                                        <span>Phone : ' . $checkEmail->phone . '</span>
                                    </p>
                                    <p class="card-title d-flex align-items-center mb-3">
                                        <span>Permission Device : ' . $checkEmail->device_limitation . '</span>
                                    </p>
                                </div>
                            </div>
                        </div>
                       <div class="col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    <!-- Header Section -->
                                    <h2 class="card-title text-center">
                                        <span class="text-success">Successfully change device usages limit</span>
                                    </h2>
                                    </div>',
                'discount' => '<p>asdfsdf  g</p>',
            ];
        } else {
            $data = [
                'deviceInfo' => '<h1 class="text-center">No Device Found</h1>',
                'info' => '<h1 class="text-center">No Student Found</h1>',
                'discount' => 'No Discount Found',
            ];
        }

        return response()->json($data);
    }
    public function diviceDelete(Request $request){
          
       UserIp::where('id',$request->deviveId)->delete();
       toast("Device is Currently Deleted", 'success');
       return redirect()->back();
    }
}
