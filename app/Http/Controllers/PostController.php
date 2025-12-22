<?php

namespace App\Http\Controllers;

use App\Events\NewPost;
use App\Models\Notification;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Tag;
use App\Models\File;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PostController extends Controller
{
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $tags = Tag::approvedTags();
        return view('pages.create_post', compact('tags'));
    }

    public function likePost($user, $actor)
    {
        event(new PostLike($user->id, $actor->name));
        return response()->json(['status' => 'liked']);

    }

    public function newPostNotification($user, $actor, $postTitle)
    {
        event(new NewPost($user->id, $actor->name, $postTitle));
        return response()->json(['status' => 'created']);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:100'],
            'text' => ['required', 'string'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['integer', 'exists:tag,id'],
            'image' => ['nullable','image','mimes:jpeg,png,jpg','max:4096']
        ]);

        $followers = Auth::user()->followers;

        DB::beginTransaction();
        try {
            $post = Auth::user()->posts()->create([
                'title' => $validated['title'],
                'text' => $validated['text'],
            ]);

            if (! empty($validated['tags'])) {
                $post->tags()->syncWithoutDetaching($validated['tags']);
            }

            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $fileName = $file->hashName();
                $file->storeAs('images/post', $fileName, 'Images');

                $post->coverphoto = $fileName;
                $post->save();
            }
            foreach ($followers as $follower) {
                $this->newPostNotification($follower, $request->user(), $post->title);
            }
            DB::commit();
            return redirect('/');
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()->with('error', 'Failed to create post.');
        }
    }


    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        $post->load(['author', 'comments' => function ($query) {
            $query->orderBy('datetime', 'desc')->orderBy('id', 'asc');
        }, 'comments.author', 'tags']);

        return view('pages.post', compact('post'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        $post->load('tags'); 

        $this->authorize('update', $post);
        
        $tags = Tag::orderBy('name')->get();   
        return view('pages.edit_post', compact('post', 'tags'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {

        $this->authorize('update', $post);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:100'],
            'text' => ['required', 'string'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['integer', 'exists:tag,id'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:4096'],
        ]);

        $post->update([
            'title' => $validated['title'],
            'text'  => $validated['text'],
        ]);

        if ($request->has('tags')) {
            $post->tags()->sync($validated['tags']);
        } else {
            $post->tags()->sync([]);
        }

        if ($request->hasFile('image')) {

            if ($post->coverphoto && Storage::disk('Images')->exists('images/post/' . $post->coverphoto)) {
                Storage::disk('Images')->delete('images/post/' . $post->coverphoto);
            }

            $file = $request->file('image');
            $fileName = $file->hashName();
            $file->storeAs('images/post', $fileName, 'Images');

            $post->coverphoto = $fileName;
            $post->save();
        }

        return redirect()->route('post.show', $post->id)->with('success', 'Post updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {

        $this->authorize('delete', $post);

        File::deleteFile('post', $post->id);

        $post->tags()->detach();
        try {
            $post->delete();
        } catch (\Illuminate\Database\QueryException $e) {
            $msg = $e->getMessage();
            if (stripos($msg, 'prevent_post_deletion_with_interactions') !== false) {
                return redirect()->back()->with('error', 'Cannot delete post: it has comments or votes.');
            }
            throw $e;
        }
                
        return redirect('/')->with('success', 'Post deleted successfully!');
    }

    public function vote(Request $request, Post $post)
    {
        
        $request->validate(['vote' => 'required|boolean']);
        
        $user = Auth::user();
        $isLike = $request->boolean('vote');
        
        $existingVote = DB::table('user_votes_post')
            ->where('post_id', $post->id)
            ->where('user_id', $user->id)
            ->first();

        Log::debug('Existing Vote', [$existingVote]);
        Log::debug('Is Like', [$isLike]);

        if ($existingVote) {
            $previousWasLike = (bool) $existingVote->rating;

            if ($previousWasLike === $isLike) {
                $post->votes()->detach($user->id);
                $status = 'removed';
            } 

            else {
                $post->votes()->updateExistingPivot($user->id, ['rating' => $isLike]);
                $status = 'updated';
            }
        } 

        else {
            $post->votes()->attach($user->id, ['rating' => $isLike]);
            $status = 'created';
        }
        $post->refresh();
        
        return response()->json([
            'rating' => $post->rating,
            'status' => $status,
            'userVote' => $status === 'removed' ? null : $isLike
        ]);
    }

    public function hide(Post $post)
    {
        $this->authorize('hide', $post);
        $post->isactive = false;
        $post->save();
        return redirect()->back()->with('success', 'Post hidden successfully!');
    }

    public function unhide(Post $post)
    {
        $this->authorize('unhide', $post);
        $post->isactive = true;
        $post->save();
        return redirect()->back()->with('success', 'Post unhidden successfully!');
    }
}