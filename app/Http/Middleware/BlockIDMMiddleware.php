<?php

namespace App\Http\Middleware;
use Closure;

class BlockIDMMiddleware
{
    public function handle($request, Closure $next)
    {
        $ip = $request->ip();
        $key = "download_attempts:$ip";
        $attempts = cache($key, 0);

        if ($attempts > 10) {
            abort(429, 'Too many requests.');
        }

        cache()->increment($key);
        cache()->put($key, $attempts + 1, 60); // Reset after 1 minute

        return $next($request);

        // $userAgent = $request->header('User-Agent');

        // // Check if the User-Agent matches IDM patterns
        // if ($userAgent && preg_match('/IDM|Internet Download Manager/i', $userAgent)) {
        //     // Log, block, or take any action here
        //     return response()->json(['message' => 'IDM is not allowed'], 403);
        // }

        // return $next($request);
    }
}
