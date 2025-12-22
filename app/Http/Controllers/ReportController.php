<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Events\NewReport;
use App\Models\Report;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class ReportController extends Controller
{
    public function show(Report $report)
    {
        Gate::authorize('access-admin');
        
        return view('pages.report-details', compact('report'));
    }

    public function NewReportNotification($user, $actor, $reportType)
    {
        event(new NewReport($user->id, $actor->name, $reportType));
        return response()->json(['status' => 'reported']);
    }

     /**
     * Store a newly created resource in storage.
     */

    public function store(Request $request)
    {
       
        $request->validate([
            'reason' => 'required|string|max:500',
            'id' => 'required|integer',           
            'type' => 'required|in:post,user,comment',
        ]);

        $data = [
            'description' => $request->reason,
            'reportstatus' => 'pending', 
            'reporttype' => $request->type, 
            'user_id' => Auth::id(),
            'datetime' => now(),
        ];

        if ($request->type === 'post') {
            $data['post_reported_id'] = $request->id;
        } elseif ($request->type === 'user') {
            $data['user_reported_id'] = $request->id;
        } elseif ($request->type === 'comment') {
            $data['comment_reported_id'] = $request->id; 
        } 
        
        //send not to the reported user
        $this->NewReportNotification(Auth::user(), $request->user(), $request->type);

        //send not to admins
        User::getAdmins()->each(function ($admin) use ($request) {
            $this->NewReportNotification($admin, $request->user(), $request->type);
        });

        Report::create($data);

        return back()->with('success', 'Report submitted successfully.');
    }
}