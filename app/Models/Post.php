<?php

namespace App\Models;

use App\Models\Comment;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Post extends Model
{
    public $timestamps = false;

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function groupPost(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class, 'post_reported_id');
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class, 'post_notify_id');
    }
}
