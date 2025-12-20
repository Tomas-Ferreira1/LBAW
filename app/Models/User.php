<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable
{
    protected $table = 'users';
    use HasFactory, Notifiable;

    public $timestamps = false;

    protected $fillable = [
        'name',
        'email',
        'password',
        'profilepicture',
        'reputation',
        'isadmin',
        'isblocked',
        'google_id'
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'isadmin'    => 'boolean',
        'isblocked'  => 'boolean',
        'password'   => 'hashed',
    ];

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

    public function getProfilePicture() {
        $picture = File::get('profile', $this->id);
        if ($picture) {
            return $picture;
        }
        return "https://ui-avatars.com/api/?name=" . urlencode($this->name) . "&background=random&size=150";
    }

    public function toggleBlocked()
    {
        $this->isblocked = ! $this->isblocked;
        $this->save();
    }

    public function deleteAccount()
    {

        $this->following()->detach();
        $this->followers()->detach();

        $this->update([
            'name' => 'deleted_user_' . $this->id,
            'email' => null,
            'password' => null,
            'profilepicture' => null,
        ]);

    }

    public function updatePassword(string $password)
    {
        $this->password = $password;
        $this->save();
    }

    public function hasGoogleId() {
        return $this->google_id !== null;
    }
}
