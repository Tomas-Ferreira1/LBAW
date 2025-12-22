<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NewPost implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $message;
    public $user_id;
    public $follower_ids;

    /**
     * @param int $user_id - The user who posted
     * @param string $username - Name of the poster
     * @param string $postTitle - Title of the post
     * @param array $follower_ids - Array of follower user IDs
     */
    public function __construct($user_id, $username, $postTitle, $follower_ids = [])
    {
        $this->user_id = $user_id;
        $this->follower_ids = $follower_ids;
        $this->message = $username.' posted: '.$postTitle;
    }

    public function broadcastOn(): array
    {
        $channels = [];
        foreach ($this->follower_ids as $followerId) {
            $channels[] = new PrivateChannel('user.' . $followerId);
        }
        return $channels;
    }

    public function broadcastAs(): string
    {
        return 'new.post';
    }
}
