<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Tag;
use App\Models\Report;
use App\Models\File;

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
            ->orderBy('num_times_proposed', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(7)
            ->withQueryString();

        if ($request->ajax()) {
            return view('partials.admin-tags-table', compact('tags'))->render();
        }

        return view('pages.admin-tag-manage', compact('tags'));
    }

    public function showReports(Request $request)
    {
        Gate::authorize('access-admin');

        $search = $request->input('search');

        $reports = Report::query()
            ->when($search, fn ($q) =>
                $q->where('reporttype', 'ILIKE', "%{$search}%")
            )
            ->orderBy('datetime', 'desc')
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('partials.admin-reports-table', compact('reports'))->render();
        }

        return view('pages.admin-report-manage', compact('reports'));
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

        DB::beginTransaction();
        try {
            File::deleteFile('profile', $user->id);
            $user->deleteAccount();
            DB::commit();
            return redirect()->route('admin-users.show')->with('status', 'User deleted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('status', 'Failed to delete account:');
        }

        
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

    public function markReportAsResolved(Report $report) {
        Gate::authorize('access-admin');

        $report->markAsResolved();

        return redirect()->route('admin-reports.show')->with('status', 'Report resolved.');

    }

}