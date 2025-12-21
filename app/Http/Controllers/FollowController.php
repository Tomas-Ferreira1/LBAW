<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Tag;
use Illuminate\Support\Facades\Auth;

class FollowController extends Controller
{
    /**
     * Follow a user.
     */
    public function store(User $user)
    {

        Auth::user()->following()->syncWithoutDetaching([$user->id]);

        Notification::create([
            'title' => auth()->user()->name . ' started following you.',
            'notificationtype' => 'follow',
            'user_id' => $user->id, 
            'actor_id' => auth()->id(),   
            'date' => now(),
        ]);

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


    public function followTag(User $user, Tag $tag)
    {
        $this->authorize('follow', $tag);

        Auth::user()->following()->syncWithoutDetaching([$tag->id]);

        return redirect()->route('profile.show', $user->id)->with('success', 'You are now following ' . $tag->name);
    }

    public function unfollowTag(User $user, Tag $tag)
    {
        $this->authorize('unfollow', $tag);

        Auth::user()->following()->detatch([$tag->id]);

        return redirect()->route('profile.show', $user->id)->with('success', 'You are no longer following ' . $tag->name);
    }

    public function toggleFollowTag(Request $request)
    {
        $tag = Tag::where('name', $request->tag_name)->firstOrFail();
        $user = Auth::user();

        $user->followsTags()->toggle($tag->id);

        $isFollowing = $user->followsTags()->where('tag_id', $tag->id)->exists();
        $message = $isFollowing ? 'You are now following ' . $tag->name : 'You stopped following ' . $tag->name;

        return redirect()->back()->with('success', $message);
    }
}