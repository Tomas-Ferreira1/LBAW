<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Group extends Model
{
    public $timestamps = false;
    protected $table = 'groups';

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'group_member', 'group_id', 'user_id')
            ->withPivot('status');
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class, 'group_reported_id');
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class, 'group_notify_id');
    }
}
