<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

class AdminController extends Controller
{

    public function show()
    {

        Gate::authorize('access-admin');
        
        $users = User::query()
            ->whereNotNull('email')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('pages.admin', compact('users'));
    }

    public function blockOrUnblock($id)
    {
        Gate::authorize('access-admin');

        $user = User::findOrFail($id);

        if ($user->isblocked) {
            $user->isblocked = false;
            $user->save();

            return redirect()->route('admin.show')->with('status', 'User unblocked successfully.');
        }

        $user->isblocked = true;
        $user->save();
        return redirect()->route('admin.show')->with('status', 'User blocked successfully.');
    }

    public function destroy($id)
    {
        Gate::authorize('access-admin');

        $user = User::findOrFail($id);
        
        if ($user->profilepicture && Storage::disk('Images')->exists('images/profile/' . $user->profilepicture)) {
            Storage::disk('Images')->delete('images/profile/' . $user->profilepicture);
        }

        $user->name = 'deleted_user_' . $user->id;
        $user->email = null;
        $user->password = null;
        $user->profilepicture = null;

        $user->save();

        return redirect()->route('admin.show')->with('status', 'User deleted successfully.');
    }
}