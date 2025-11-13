<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    public function userReport()
    {
        return $this->belongsTo(User::class);
    }
}
