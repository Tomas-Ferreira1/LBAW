<?php

namespace App\Http\Controllers;

use App\Events\CommentLike;
use App\Events\NewComment;
use App\Models\Post;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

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
    public function likeComment($user, $actor)
    {
        event(new CommentLike($user->id, $actor->name));
        return response()->json(['status' => 'liked']);

    }

    public function newComment($user, $actor, $postTitle)
    {
        event(new NewComment($user->id, $actor->name, $postTitle));
        return response()->json(['status' => 'commented']);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            
            $validated = $request->validate([
                'text' => ['required', 'string', 'max:1000'],
                'post_id' => ['required', 'integer', 'exists:post,id'],
                'author_id' => ['required', 'integer', 'exists:users,id']
            ]);

            $followers = Auth::user()->followers;

            $post = Post::findOrFail($validated['post_id']);
            
            $post->comments()->create($validated);

            foreach ($followers as $follower) {
                $this->newComment($follower, $request->user(), $post->title);
            }

            DB::commit();
            return redirect('/post/' . $validated['post_id'])->with('success', 'Comment added.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Failed to add comment.');
        }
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
    public function update(Request $request, Comment $comment)
    {
        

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
    public function destroy(Comment $comment)
    {
        

        $this->authorize('delete', $comment);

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

    public function getText(Comment $comment)
    {
        
        $this->authorize('update', $comment);
        
        return response()->json(['text' => $comment->text]);
    }

    public function hide(Comment $comment)
    {
        
        $this->authorize('hide', $comment);

        $comment->isactive = false;
        $comment->save();

        return redirect()->route('post.show', $comment->post_id)->with('success', 'Comment hidden.');
    }

    public function unhide(Comment $comment)
    {
        
        $this->authorize('unhide', $comment);

        $comment->isactive = true;
        $comment->save();

        return redirect()->route('post.show', $comment->post_id)->with('success', 'Comment now visible.');
    }
}