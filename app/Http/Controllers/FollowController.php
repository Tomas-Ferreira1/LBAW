<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class FollowController extends Controller
{
    /**
     * Follow a user.
     */
    public function store($id)
    {
        $user = User::findOrFail($id);

        $this->authorize('follow', $user);

        Auth::user()->following()->syncWithoutDetaching([$user->id]);

        return redirect()->route('profile.show', $user->id)->with('success', 'You are now following ' . $user->name);
    }

    /**
     * Unfollow a user.
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        $this->authorize('unfollow', $user);

        Auth::user()->following()->detach($user->id);

        return redirect()->route('profile.show', $user->id)->with('success', 'You are no longer following ' . $user->name);
    }

}