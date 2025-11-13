<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    public function userNotification()
    {
        return $this->belongsTo(User::class);
    }
}
