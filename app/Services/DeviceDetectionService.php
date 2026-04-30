<?php

namespace App\Services;

use DeviceDetector\DeviceDetector;
use Illuminate\Support\Facades\Log;

class DeviceDetectionService
{
    protected $deviceDetector;

    public function __construct()
    {
        $userAgent = request()->header('User-Agent') ?? '';
        $this->deviceDetector = new DeviceDetector($userAgent);
        $this->deviceDetector->parse();
    }

    /**
     * Get the full device details (brand, model, OS version)
     *
     * @return string
     */
    public function getDeviceDetails()
{
    $userAgent = request()->header('User-Agent') ?? '';

    // Debug: Log the User-Agent for checking
    Log::info('User-Agent: ' . $userAgent);

    $androidVersion = null;
    $deviceName = null;

    // Detect OS Version (Android / iOS)
    if (preg_match('/Android (\d+(\.\d+)?)/i', $userAgent, $matches)) {
        $androidVersion = "Android " . $matches[1];
    }

    // Check iPhone models
    if (preg_match('/\((iPhone);.*?OS (\d+_\d+)/i', $userAgent, $matches)) {
        return $matches[1] . " (iOS " . str_replace('_', '.', $matches[2]) . ")";
    }

    // Check iPad models
    if (preg_match('/\((iPad);.*?OS (\d+_\d+)/i', $userAgent, $matches)) {
        return $matches[1] . " (iOS " . str_replace('_', '.', $matches[2]) . ")";
    }

    // Check Samsung devices
    if (preg_match('/(SM-[A-Za-z0-9]+|Galaxy [A-Za-z0-9]+)/i', $userAgent, $matches)) {
        return "Samsung " . $matches[1] . ($androidVersion ? " ($androidVersion)" : "");
    }

    // Check Xiaomi devices
    if (preg_match('/(Redmi|Mi|Poco|BlackShark|M200[0-9A-Za-z]+)/i', $userAgent, $matches)) {
        return "Xiaomi " . trim($matches[0]) . ($androidVersion ? " ($androidVersion)" : "");
    }

    // Check OnePlus devices
    if (preg_match('/(ONEPLUS\s[A-Za-z0-9]+)/i', $userAgent, $matches)) {
        return trim($matches[1]) . ($androidVersion ? " ($androidVersion)" : "");
    }

    // Check Google Pixel devices
    if (preg_match('/(Pixel\s[^\s]+)/i', $userAgent, $matches)) {
        return "Google " . trim($matches[1]) . ($androidVersion ? " ($androidVersion)" : "");
    }

    // Check Oppo devices
    if (preg_match('/(Oppo|CPH[0-9]+)/i', $userAgent, $matches)) {
        return "Oppo " . trim($matches[0]) . ($androidVersion ? " ($androidVersion)" : "");
    }

    // Check Realme devices
    if (preg_match('/(Realme\s?[A-Za-z0-9]+|RMX[0-9]+)/i', $userAgent, $matches)) {
        return "Realme " . trim($matches[0]) . ($androidVersion ? " ($androidVersion)" : "");
    }

    // Check Huawei and Honor devices
    if (preg_match('/(Huawei|Honor|LYA-L29|POT-LX1)[^;]+/i', $userAgent, $matches)) {
        return trim($matches[0]) . ($androidVersion ? " ($androidVersion)" : "");
    }

    // Check other common Android devices
    if (preg_match('/(Vivo|Motorola|Sony|LG|ZenFone|Nokia)[^;]+/i', $userAgent, $matches)) {
        return trim($matches[0]) . ($androidVersion ? " ($androidVersion)" : "");
    }

    // **Generic Android Device Detection (Fallback)**
    if (preg_match('/\((?:Linux; Android \d+); ([^;]+) Build/i', $userAgent, $matches)) {
        return trim($matches[1]) . ($androidVersion ? " ($androidVersion)" : "");
    }

    return "Unknown Device"; // Only return if no device is detected
}

}
