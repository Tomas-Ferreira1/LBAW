<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Comment extends Model
{
    public $timestamps = false;
    protected $table = 'comment';

    protected $fillable = [
        'text',
        'datetime',
        'author_id',
        'post_id',
        'rating',
        'isactive'
    ];

    protected $casts = [
        'isactive' => 'boolean',
    ];

    protected $attributes = [
        'rating' => 0,
        'isactive' => true,
    ];


    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class, 'post_id');
    }


    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class, 'comment_notify_id');
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class, 'comment_reported_id');
    }

    public function votes() : HasMany
    {
        return $this->hasMany(UserVotesComment::class, 'comment_id');
    }
}
