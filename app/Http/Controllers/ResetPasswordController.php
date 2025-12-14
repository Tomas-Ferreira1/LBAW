<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Auth\Events\Registered;

class ResetPasswordController extends Controller
{
    
    public function forgotpasswordForm()
    {
        return view('pages.forgot_password');
    }

    public function resetpasswordForm($token)
    {
        $email = PasswordReset::getEmailByToken($token);
        return view('pages.reset_password', ['email' => $email, 'token' => $token]);
    }

    public function resetpassword(Request $request)
    {

        $user = User::where('email', $request->email)->first();

        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
            'token' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if (PasswordReset::validateToken($request->email, $request->token) === false) {
            return redirect()->back()->with('error', 'Invalid or expired password reset token.');
        }

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $newPassword = $request->password;
        $user->updatePassword(Hash::make($newPassword));

        return redirect()->route('login')->with('status', 'Password has been reset successfully. You can now log in with your new password.');
    }
}