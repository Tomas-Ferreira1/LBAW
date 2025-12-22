<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UserTag extends Model
{
    use HasFactory;

    protected $table = 'user_tag';

    public $timestamps = false;

    public $incrementing = false;

    protected $fillable = [
        'user_id',
        'tag_id',
    ];
}
