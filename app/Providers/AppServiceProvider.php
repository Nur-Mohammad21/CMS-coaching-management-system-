<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {

    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
{
    Paginator::useBootstrap();

    View::composer('*', function ($view) {
        $request = app()->make('request'); // Get the request instance
        $deviceId = $request->ip(); // Retrieve IP address
        $userAgent = $request->header('User-Agent'); // Retrieve user agent
        $ipAddress = md5( $userAgent); // Generate device ID
        $view->with('ipAddress', $ipAddress); // Share IP globally
    });
}

}
