<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends Model
{
    public $timestamps = false;

    public function userNotification(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
