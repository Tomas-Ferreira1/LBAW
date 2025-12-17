<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Tag extends Model
{
    protected $table = "tag";
    public $timestamps = false;

    protected $fillable = [
        'name',
        'status',
    ];

    protected $attributes = [
        'status' => 'pending',
    ];


    public function tagFollower(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }

    public function posts(): BelongsToMany
    {
        return $this->belongsToMany(Post::class);
    }

    public function approve()
    {
        $this->status = 'approved';
        $this->save();
    }

    public function reject()
    {
        $this->delete();
    }

    public static function approvedTags()
    {
        return self::where('status', 'approved')->get();
    }
}
