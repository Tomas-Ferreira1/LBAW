<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Tag extends Model
{
    public $timestamps = false;

    public function tagFollower(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }
}
