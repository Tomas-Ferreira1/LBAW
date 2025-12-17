<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use App\Models\Tag;

class AdminController extends Controller
{

    public function showUsers(Request $request)
    {
        Gate::authorize('access-admin');

        $search = $request->input('search');

        $users = User::query()
            ->whereNotNull('email')
            ->when($search, fn($q) => $q->where('email', 'ILIKE', "%{$search}%"))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('partials.admin-users-table', compact('users'))->render();
        }

        return view('pages.admin-user-manage', compact('users'));
    }

    public function showTags(Request $request)
    {
        Gate::authorize('access-admin');

        $search = $request->input('search');

        $tags = Tag::query()
            ->when($search, fn ($q) =>
                $q->where('name', 'ILIKE', "%{$search}%")
            )
            ->orderBy('name')
            ->paginate(7)
            ->withQueryString();

        if ($request->ajax()) {
            return view('partials.admin-tags-table', compact('tags'))->render();
        }

        return view('pages.admin-tag-manage', compact('tags'));
    }


    public function blockOrUnblock(User $user)
    {
        Gate::authorize('access-admin');

        $user->toggleBlocked();

        $status = $user->isblocked ? 'User blocked successfully.' : 'User unblocked successfully.';

        return redirect()->route('admin-users.show')->with('status', $status);
    }

    public function destroy(User $user)
    {
        Gate::authorize('access-admin');
        
        if ($user->profilepicture && Storage::disk('Images')->exists('images/profile/' . $user->profilepicture)) {
            Storage::disk('Images')->delete('images/profile/' . $user->profilepicture);
        }

        $user->deleteAccount();

        return redirect()->route('admin-users.show')->with('status', 'User deleted successfully.');
    }

    public function approveTags(Tag $tag) {
        Gate::authorize('access-admin');

        $tag->approve();

        return redirect()->route('admin-tags.show')->with('status', 'Tag approved successfully.');
    }

    public function rejectTags(Tag $tag) {
        Gate::authorize('access-admin');

        $tag->reject();

        return redirect()->route('admin-tags.show')->with('status', 'Tag rejected successfully.');
    }
}