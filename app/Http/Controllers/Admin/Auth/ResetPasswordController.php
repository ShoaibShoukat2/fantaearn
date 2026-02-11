<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Models\Admin;
use App\Models\AdminPasswordReset;
use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\ResetsPasswords;
use Illuminate\Support\Facades\Password;
use Illuminate\Http\Request;


class ResetPasswordController extends Controller
{
    /*
        |--------------------------------------------------------------------------
        | Password Reset Controller
        |--------------------------------------------------------------------------
        |
        | This controller is responsible for handling password reset requests
        | and uses a simple trait to include this behavior. You're free to
        | explore this trait and override any methods you wish to tweak.
        |
        */

    use ResetsPasswords;

    /**
     * Where to redirect users after login / registration.
     *
     * @var string
     */
    public $redirectTo = '/admin/dashboard';


    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('admin.guest');
    }

    /**
     * Display the password reset view for the given token.
     *
     * If no token is present, display the link request form.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  string|null  $token
     * @return \Illuminate\Http\Response
     */
    public function showResetForm(Request $request, $token)
    {
        $pageTitle = "Account Recovery";
        
        // Validate token format
        if (!$token || strlen($token) !== 64) {
            $notify[] = ['error', 'Invalid reset token format'];
            return to_route('admin.password.reset')->withNotify($notify);
        }
        
        $resetToken = AdminPasswordReset::where('token', $token)
                                       ->where('status', 0)
                                       ->first();

        if (!$resetToken) {
            $notify[] = ['error', 'Invalid or expired verification code'];
            return to_route('admin.password.reset')->withNotify($notify);
        }
        
        // Check token expiration (24 hours)
        $tokenAge = now()->diffInHours($resetToken->created_at);
        if ($tokenAge > 24) {
            $resetToken->status = 1; // Mark as expired
            $resetToken->save();
            $notify[] = ['error', 'Reset token has expired'];
            return to_route('admin.password.reset')->withNotify($notify);
        }
        
        $email = $resetToken->email;
        return view('admin.auth.passwords.reset', compact('pageTitle', 'email', 'token'));
    }


    public function reset(Request $request)
    {
        $this->validate($request, [
            'email' => 'required|email',
            'token' => 'required|string|size:64', // Ensure token is proper length
            'password' => 'required|confirmed|min:8', // Increase minimum password length
        ]);

        $reset = AdminPasswordReset::where('token', $request->token)
                                  ->where('email', $request->email)
                                  ->where('status', 0)
                                  ->orderBy('created_at', 'desc')
                                  ->first();
        
        if (!$reset) {
            $notify[] = ['error', 'Invalid or expired reset token'];
            return to_route('admin.login')->withNotify($notify);
        }

        // Check token expiration (24 hours)
        $tokenAge = now()->diffInHours($reset->created_at);
        if ($tokenAge > 24) {
            $reset->status = 1; // Mark as used
            $reset->save();
            $notify[] = ['error', 'Reset token has expired'];
            return to_route('admin.login')->withNotify($notify);
        }

        $user = Admin::where('email', $reset->email)->first();
        
        if (!$user) {
            $notify[] = ['error', 'User not found'];
            return to_route('admin.login')->withNotify($notify);
        }

        // Verify email matches
        if ($user->email !== $request->email) {
            $notify[] = ['error', 'Email mismatch'];
            return to_route('admin.login')->withNotify($notify);
        }

        $user->password = bcrypt($request->password);
        $user->save();
        
        // Mark token as used
        $reset->status = 1;
        $reset->save();

        // Invalidate all other reset tokens for this user
        AdminPasswordReset::where('email', $user->email)
                          ->where('status', 0)
                          ->update(['status' => 1]);

        $userIpInfo = getIpInfo();
        $userBrowser = osBrowser();
        notify($user, 'PASS_RESET_DONE', [
            'operating_system' => $userBrowser['os_platform'],
            'browser' => $userBrowser['browser'],
            'ip' => $userIpInfo['ip'],
            'time' => $userIpInfo['time']
        ],['email'],false);

        $notify[] = ['success', 'Password changed successfully'];
        return to_route('admin.login')->withNotify($notify);
    }

    /**
     * Get the broker to be used during password reset.
     *
     * @return \Illuminate\Contracts\Auth\PasswordBroker
     */
    public function broker()
    {
        return Password::broker('admins');
    }

    /**
     * Get the guard to be used during password reset.
     *
     * @return \Illuminate\Contracts\Auth\StatefulGuard
     */
    protected function guard()
    {
        return auth()->guard('admin');
    }
}
