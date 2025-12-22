<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Exception;

class GoogleController extends Controller
{
    /**
     * Redirect the user to the Google authentication page.
     */
    public function redirect() {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Obtain the user information from Google and handle login/registration.
     */
    public function callbackGoogle() {

        try {
            $google_user = Socialite::driver('google')->stateless()->user();
        
            // Find an existing user by Google ID or email
            $user = User::where('google_id', $google_user->getId())
            ->orWhere('email', $google_user->getEmail())->first();
            
            // If no user is found, create a new one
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
            // If the user is blocked, prevent login
            else if ($user->isblocked) {
                return redirect()->route('login')->with('error', 'Your account has been blocked.');
            }
            // If the user exists and is not blocked, log them in
            else {
                // If the user exists via email but hasn't linked Google, add the Google ID
                if (!$user->google_id) {
                    $user->google_id = $google_user->getId();
                    $user->save();
                }
                Auth::login($user);
            }

            return redirect()->intended(route('profile.show', Auth::id()));
        } catch (Exception $e) {
            // Redirect with an error if Google authentication fails
            return redirect()->route('login')->with('error', 'Google login failed. Please try again.');
        }
    }
}
