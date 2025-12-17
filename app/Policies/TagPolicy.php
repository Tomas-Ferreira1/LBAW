<?php

namespace App\Policies;

use App\Models\Tag;
use Illuminate\Auth\Access\Response;

class TagPolicy
{
    public function view(Tag $tag) {
        return $tag->status === 'approved';
    }
}
