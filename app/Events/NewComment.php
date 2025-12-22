<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NewComment implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $message;
    public $user_id;
    public $target_user_id;

    /**
     * @param int $user_id - The user who commented (performer)
     * @param string $username - Name of the commenter
     * @param object $post - The post object
     * @param int $target_user_id - The post author (receiver)
     */
    public function __construct($user_id, $username, $post, $target_user_id)
    {
        $this->user_id = $user_id;
        $this->target_user_id = $target_user_id;
        $this->message = $username.' commented in your '. $post->title.' post.';
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('user.' . $this->target_user_id),
        ];
    }

    public function broadcastAs(): string
    {
        return 'new.comment';
    }
}
