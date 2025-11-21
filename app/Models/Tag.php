<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Tag extends Model
{
    protected $table = "tag";
    public $timestamps = false;


    public function tagFollower(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }

    //Many to Many relation with posts
    public function posts(): BelongsToMany
    {
        return $this->belongsToMany(Post::class);
    }
}
