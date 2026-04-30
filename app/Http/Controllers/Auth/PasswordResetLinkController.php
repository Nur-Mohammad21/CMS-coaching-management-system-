<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\SendEmailForFoprgetPassword;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    /**
     * Display the password reset link request view.
     */
    public function create(): View
    {
        //return view('auth.forgot-password');
        $title = "Forgot Password";
        return view('auth.user-forgot-password',compact('title'));
    }

    /**
     * Handle an incoming password reset link request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);
        // dd($request->all());
        // We will send the password reset link to this user. Once we have attempted
        // to send the link, we will examine the response then see the message we
        // need to show to the user. Finally, we'll send out a proper response.

        // Mail::to('athenicschool@gmail.com')->send(new SendEmailForFoprgetPassword());

        $status = Password::sendResetLink(
            $request->only('email')
        );
          
        //  dd(Password::RESET_LINK_SENT);

        // toast("Password Reset Link Send Your Email",'success');

        return $status == Password::RESET_LINK_SENT
               
        
            ? back()->with('status', __($status))

            : back()->withInput($request->only('email'))


                ->withErrors(['email' => __($status)]);
    }
}
