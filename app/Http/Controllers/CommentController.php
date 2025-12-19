<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'text' => ['required', 'string', 'max:1000'],
            'post_id' => ['required', 'integer', 'exists:post,id'],
            'author_id' => ['required', 'integer', 'exists:users,id']
        ]);

        $post = Post::findOrFail($validated['post_id']);

        $post->comments()->create($validated);

        return redirect('/post/' . $validated['post_id'])->with('success', 'Comment added.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $comment = Comment::findOrFail($id);

        $this->authorize('update', $comment);

        $validated = $request->validate([
            'text' => ['required', 'string', 'max:1000'],
        ]);

        $comment->text = $validated['text'];
        $comment->save();

        return redirect()->route('post.show', $comment->post_id)->with('success', 'Comment updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $comment = Comment::findOrFail($id);

        $this->authorize('delete', arguments: $comment);

        try {
            $comment->delete();
        } catch (\Illuminate\Database\QueryException $e) {
            $msg = $e->getMessage();
            if (stripos($msg, 'prevent_comment_deletion_with_votes') !== false) {
                return redirect()->back()->with('error', 'Cannot delete comment: it has likes/dislikes.');
            }
            throw $e;
        }        
        return redirect()->route('post.show', $comment->post_id)->with('success', 'Comment deleted.');
    }

    public function getText($id)
    {
        $comment = Comment::findOrFail($id);
        $this->authorize('update', $comment);
        return response()->json(['text' => $comment->text]);
    }

    public function hide(string $id)
    {
        $comment = Comment::findOrFail($id);
        $this->authorize('hide', $comment);

        $comment->isactive = false;
        $comment->save();

        return redirect()->route('post.show', $comment->post_id)->with('success', 'Comment hidden.');
    }

    public function unhide(string $id)
    {
        $comment = Comment::findOrFail($id);
        $this->authorize('unhide', $comment);

        $comment->isactive = true;
        $comment->save();

        return redirect()->route('post.show', $comment->post_id)->with('success', 'Comment now visible.');
    }
}
