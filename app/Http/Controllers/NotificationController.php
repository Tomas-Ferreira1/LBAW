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

    public function clearAll(){
        Notification::where('user_id', auth()->id())
            ->where('notificationRead', false)
            ->update(['notificationRead' => true]);

        return response()->json(['success' => true]);
    }

    public function markAsRead($id) {
        Log::debug('MARK AS READ', [$id]);
        $notification = Notification::where('user_id', Auth::id())->findOrFail($id);
        $notification->update(['notificationread' => true]);
        
        return response()->json(['success' => true]);
    }
}
