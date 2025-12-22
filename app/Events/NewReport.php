<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NewReport
{
     use Dispatchable, InteractsWithSockets, SerializesModels;

    public $message;
    public $user_id;
    /**
     * Create a new event instance.
     */
    public function __construct($user_id, $username, $reportType)
    {
        $this->user_id = $user_id;
        $this->message = $username.' reported a '.$reportType;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('notifications'),
        ];
    }

    public function broadcastAs(): string
    {
        return 'new.report';
    }
}
