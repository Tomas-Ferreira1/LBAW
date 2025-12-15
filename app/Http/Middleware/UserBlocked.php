<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class UserBlocked
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if ($user && $user->isblocked) {
            Auth::logout(); 
            $request->session()->invalidate(); 
            $request->session()->regenerateToken();

            return redirect('/login')->withErrors([
                'blocked' => 'Your account has been blocked. Please contact support for more information.',
            ]);
        }

        return $next($request);
    }
}
