<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // O teu SQL não usa timestamps automáticos
    public $timestamps = false;

    /**
     * Atributos que podem ser preenchidos em massa.
     * IMPORTANTE: Tudo em minúsculas para funcionar com o PostgreSQL
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'profilepicture', // minúsculas
        'reputation',
        'isadmin',        // minúsculas
        'isblocked',      // minúsculas
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'isadmin'    => 'boolean', // minúsculas
        'isblocked'  => 'boolean', // minúsculas
        'password'   => 'hashed',
    ];

    // --- Relações ---

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class, 'author_id');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class, 'author_id');
    }
    
    public function createdGroups(): HasMany
    {
        return $this->hasMany(Group::class, 'creator_id');
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class, 'user_id');
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class, 'user_reported_id');
    }

    public function groups(): BelongsToMany
    {
        return $this->belongsToMany(Group::class, 'group_member', 'user_id', 'group_id')
            ->withPivot('status');
    }

    public function followsTags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'user_tag', 'user_id', 'tag_id');
    }

    public function following(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_follows_user', 'follower_id', 'followed_id');
    }

    public function followers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_follows_user', 'followed_id', 'follower_id');
    }
}