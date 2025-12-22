<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\User;

class NewReport implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $message;
    public $user_id;
    public $admin_ids;

    public function __construct($user_id, $username, $reportType)
    {
        $this->user_id = $user_id;
        $this->message = $username.' reported a '.$reportType;
        $this->admin_ids = User::where('is_admin', true)->pluck('id')->toArray();
    }

    public function broadcastOn(): array
    {
        $channels = [];
        foreach ($this->admin_ids as $adminId) {
            $channels[] = new PrivateChannel('user.' . $adminId);
        }
        return $channels;
    }

    public function broadcastAs(): string
    {
        return 'new.report';
    }
}