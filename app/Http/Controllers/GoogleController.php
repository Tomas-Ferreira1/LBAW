<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class GoogleController extends Controller
{
    public function redirect() {
        return Socialite::driver('google')->redirect();
    }

    public function callbackGoogle() {

        try {
            $google_user = Socialite::driver('google')->stateless()->user();
        
            $user = User::where('google_id', $google_user->getId())
            ->orWhere('email', $google_user->getEmail())->first();
            
            if (!$user) {

                $new_user = User::create([
                    'name' => $google_user->getName(),
                    'email' => $google_user->getEmail(),
                    'google_id' => $google_user->getId(),
                    'isadmin' => false,
                    'isblocked' => false,
                ]);

                Auth::login($new_user);

            } 
            else if ($user->isblocked) {
                return redirect()->route('login')->with('error', 'Your account has been blocked.');
            }
            else {
                if (!$user->hasGoogleId()) {
                    $user->google_id = $google_user->getId();
                }
                Auth::login($user);
            }

            return redirect()->intended(route('profile.show', Auth::id()));
        } catch (Exception $e) {
            return redirect()->route('login')->with('error', 'Google login failed. Please try again.');
        }
    }
}
