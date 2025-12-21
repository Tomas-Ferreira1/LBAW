<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class FollowUser implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $message;
    public $user_id;

    /**
     * Create a new event instance.
     */
    public function __construct($user_id, $username)
    {
        $this->user_id = $user_id;
        $this->message = 'You followed '. $username;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        // Define the channel to broadcast on. This is a public channel, but using a private or presence channel is recommended for real applications.
        return [
            new Channel('notifications'),
        ];
    }

    public function broadcastAs(): string
    {
        // Define the event name for the broadcast
        return 'follow.user';
    }

}
