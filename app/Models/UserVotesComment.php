<?php

namespace App\Models;

use App\Models\Comment;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserVotesComment extends Model
{
    public $incrementing = false;
    protected $table = 'user_votes_comment';
    
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'comment_id',
        'rating'
    ];

    protected $casts = [
        'rating' => 'boolean'
    ];

    public function comment(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(Comment::class);
    }
}
