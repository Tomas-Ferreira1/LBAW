<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\File;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show(User $user)
    {
        $user->loadCount(['posts', 'followers', 'following']);

        $posts = $user->posts()->orderBy('datetime', 'desc')->get();

        return view('pages.profile', [
            'user' => $user,
            'posts' => $posts,
            'postsCount' => $user->posts_count,
            'followersCount' => $user->followers_count,
            'followingCount' => $user->following_count
        ]);
    }

    public function edit(User $user)
    {
        $this->authorize('update', $user);

        return view('pages.edit_profile', ['user' => $user]);
    }

    public function update(Request $request, User $user)
    {   
        $this->authorize('update', $user);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        
        $user->name = $request->input('name');
        $user->email = $request->input('email');

        if ($request->hasFile('image')) {

            if ($user->profilepicture && Storage::disk('Images')->exists('images/profile/' . $user->profilepicture)) {
                Storage::disk('Images')->delete('images/profile/' . $user->profilepicture);
            }

            $file = $request->file('image');
            $fileName = $file->hashName();
            $file->storeAs('images/profile', $fileName, 'Images');

            $user->profilepicture = $fileName;
            $user->save();
        }

        if ($request->filled('password')) {
            $user->password = Hash::make($request->input('password'));
        }

        $user->save();

        return redirect()->route('profile.show', $user->id)->with('status', 'Profile updated successfully!');
    }

    public function destroy(User $user)
    {
        $this->authorize('delete', $user);

        DB::beginTransaction();
        try {
            File::deleteFile('profile', $user->id);
            
            if (Auth::id() === $user->id) {
                Auth::logout();
            }
            
            $user->deleteAccount();
            DB::commit();

            return redirect('login')->with('status', 'Account deleted successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Failed to delete account.');
        }
    }
}