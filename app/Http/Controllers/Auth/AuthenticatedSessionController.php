<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use App\Models\UserIp;
use App\Providers\RouteServiceProvider;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create()
    {
        $title = "Login";
        return view('auth.user_Login', compact('title'));
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request)
    {
        
        // dd($request->all());

        $user = User::where('type','student')->where('email', $request->email)->first();

        if($user){
        $userIp = UserIp::where('user_id',$user->id)->where('device_id',request()->cookie('deviceId'))->first();

        // dd( $userIp);

        if($userIp){
            $userIp->last_login  = Carbon::now();
            $userIp->save();
          }
       }
 
        try {
            // Attempt to authenticate using LoginRequest's authentication logic
            $request->authenticate();

            // Regenerate session to prevent fixation attacks
            $request->session()->regenerate();

            // Redirect based on user type
            $user = Auth::user();
            if ($user->type === 'super_admin' || $user->type === 'admin') {
                toast('Login Successfully... :)', 'success');
                return redirect()->route('admin.dashboard');
            } elseif ($user->type === 'student') {
                toast('Login Successfully... :)', 'success');
                return redirect()->route('student.dashboard');
            }

            // Handle unexpected user type
            Auth::logout();
            toast('Unauthorized user type.', 'error');
            return redirect()->route('login');

        } catch (\Exception $e) {
            // Log the error and redirect
            logger()->error('Login error: ' . $e->getMessage());
            toast('Invalid Email & Password. Please Try Again', 'error');
            return redirect()->route('login');
        }
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        toast('Logout Successfully... :)', 'success');
        return redirect('/');
    }
}
