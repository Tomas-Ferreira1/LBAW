<?php
namespace App\Http\Controllers;

use App\Events\CommentLike;
use App\Models\Comment;
use App\Models\UserVotesComment;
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
            $this->authorize('interact', $comment);

            $comment->votes()->create([
                'user_id' => Auth::id(),
                'comment_id' => $validated['id'],
                'rating' => $validated['vote'] === 'up',
            ]);
            event(new CommentLike(Auth::id(), Auth::user()->name, $comment->text, $comment->author_id));
        }

        return back();
    }

    public function update(Request $request, Comment $comment)
    {
        
        $validated = $request->validate([
            'vote' => ['required', 'in:up,down'],
        ]);

        UserVotesComment::where('comment_id', $comment->id)
            ->where('user_id', Auth::id())
            ->update(['rating' => $validated['vote'] === 'up']);

        return back();
    }

    public function destroy(Comment $comment)
    {
        UserVotesComment::where('comment_id', $comment->id)
            ->where('user_id', Auth::id())
            ->delete();

        return back();
    }
}