<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = Notification::where('user_id', auth()->id())
            ->where('notificationread', 'false')
            ->with(['actor', 'post', 'comment'])
            ->orderBy('date', 'desc')
            ->orderBy('id', 'desc')
            ->limit(20)
            ->get();

        return response()->json($notifications);
    }

    public function readAll(){
        Notification::where('user_id', auth()->id())
            ->where('notificationread', false)
            ->update(['notificationread' => true]);

        return response()->json(['success' => true]);
    }

    public function markAsRead(Notification $notification) {
        
        if ($notification->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        Log::debug('MARK AS READ', [$notification->id]);
        
        $notification->update(['notificationread' => true]);
        
        return response()->json(['success' => true]);
    }
}