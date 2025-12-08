<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;

class VoteController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => ['required', 'in:post,comment'],
            'vote' => ['required', 'in:up,down'],
            'id' => ['required', 'integer', 'exists:comment,id'],
            'user_id' => ['required', 'integer', 'exists:users,id'],
        ]);

        if ($validated['type'] == 'comment') {
            $comment = Comment::findOrFail($validated['id']);

            $comment->votes()->create([
                'comment_id' => $validated['id'],
                'user_id' => $validated['user_id'],
                'rating' => $validated['vote'] === 'up',
            ]);

            return;
        }
    }
}
