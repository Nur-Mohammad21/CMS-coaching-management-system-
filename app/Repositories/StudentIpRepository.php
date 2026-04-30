<?php

namespace App\Repositories;

use App\Models\LikeCount;
use App\Models\UserFollow;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class StudentIpRepository
{
    public function studentPost($userAgent)
    {
        $browser = 'Unknown';
        $platform = 'Unknown';
        $device = 'Unknown';
    
        // Detect browser with more accuracy
        if (strpos($userAgent, 'Edg') !== false) {
            $browser = 'Edge';
        } elseif (strpos($userAgent, 'OPR') !== false || strpos($userAgent, 'Opera') !== false) {
            $browser = 'Opera';
        } elseif (strpos($userAgent, 'Baidu') !== false || strpos($userAgent, 'BaiduBrowser') !== false) {
            $browser = 'Baidu Browser';
        } elseif (strpos($userAgent, 'Brave') !== false || (strpos($userAgent, 'Chrome') !== false && strpos($userAgent, 'Edg') === false && isset($_SERVER['HTTP_SEC_CH_UA']) && strpos($_SERVER['HTTP_SEC_CH_UA'], 'Brave') !== false)) {
            $browser = 'Brave';
        } elseif (strpos($userAgent, 'Firefox') !== false) {
            $browser = 'Firefox';
        } elseif (strpos($userAgent, 'Chrome') !== false) {
            $browser = 'Chrome';
        } elseif (strpos($userAgent, 'Safari') !== false) {
            $browser = 'Safari';
        } elseif (strpos($userAgent, 'MSIE') !== false || strpos($userAgent, 'Trident') !== false) {
            $browser = 'Internet Explorer';
        }
    
        // Detect platform
        if (strpos($userAgent, 'Windows') !== false) {
            $platform = 'Windows';
        } elseif (strpos($userAgent, 'Macintosh') !== false) {
            $platform = 'Mac';
        } elseif (strpos($userAgent, 'iPhone') !== false) {
            $platform = 'iPhone';
        } elseif (strpos($userAgent, 'iPad') !== false) {
            $platform = 'iPad';
        } elseif (strpos($userAgent, 'Android') !== false) {
            $platform = 'Android';
        } elseif (strpos($userAgent, 'Linux') !== false) {
            $platform = 'Linux';
        }
    
        // Determine device type
        if (strpos($userAgent, 'Mobile') !== false) {
            $device = 'Mobile';
        } elseif (strpos($userAgent, 'Tablet') !== false) {
            $device = 'Tablet';
        } else {
            $device = 'Desktop';
        }
    
        return [
            'browser' => $browser,
            'platform' => $platform,
            'device' => $device,
        ];  
    }
     
    
    
    
}
