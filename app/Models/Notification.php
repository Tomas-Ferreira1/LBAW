<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $table = 'notification';
    public $timestamps = false;

    protected $fillable = [
        'title',
        'date',
        'notificationread',
        'notificationtype',
        'user_id',
        'actor_id',
        'post_notify_id',
        'comment_notify_id',
        'report_notify_id'
    ];
    //receiver of the noti
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    //user triggering the noti
    public function actor()
    {
        return $this->belongsTo(User::class, 'actor_id');
    }

    public function post()
    {
        return $this->belongsTo(Post::class, 'post_notify_id');
    }

    public function comment()
    {
        return $this->belongsTo(Comment::class, 'comment_notify_id');
    }
}
