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

    public function blockOrUnblock(User $user)
    {
        Gate::authorize('access-admin');

        $user->toggleBlocked();

        $status = $user->isblocked ? 'User blocked successfully.' : 'User unblocked successfully.';

        return redirect()->route('admin.show')->with('status', $status);
    }

    public function destroy(User $user)
    {
        Gate::authorize('access-admin');
        
        if ($user->profilepicture && Storage::disk('Images')->exists('images/profile/' . $user->profilepicture)) {
            Storage::disk('Images')->delete('images/profile/' . $user->profilepicture);
        }

        $user->deleteAccount();

        return redirect()->route('admin.show')->with('status', 'User deleted successfully.');
    }
}