<?php 


namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class BlockIDM
{
    // public function handle(Request $request, Closure $next)
    // {
    //     $blockedUserAgents = ['IDM', 'Internet Download Manager']; // Add other identifiers if needed
    //     if (in_array($request->header('User-Agent'), $blockedUserAgents)) {
    //         return response('Download manager is not allowed.', 403);
    //     }

    //     return $next($request);
    // }
    
    public function handle(Request $request, Closure $next)
    {
        // Proceed with the request and get the response
        $response = $next($request);

        // Add headers to discourage downloading
        $response->headers->set('Content-Disposition', 'inline; filename="no-download"');
        $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
        $response->headers->set('Pragma', 'no-cache');

        return $response;
    }
}