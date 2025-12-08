<?php
namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VoteController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => ['required', 'in:post,comment'],
            'vote' => ['required', 'in:up,down'],
            'id' => ['required', 'integer', 'exists:comment,id'],
        ]);

        if ($validated['type'] === 'comment') {
            $comment = Comment::findOrFail($validated['id']);

            $comment->votes()->create([
                'user_id' => Auth::id(),
                'comment_id' => $validated['id'],
                'rating' => $validated['vote'] === 'up',
            ]);
        }

        return back();
    }
}
