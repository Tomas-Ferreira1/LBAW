<?php

namespace App\Http\Controllers;

use App\Events\NewPost;
use App\Events\PostLike;
use App\Models\Notification;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Tag;
use App\Models\File;
use App\Models\User;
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

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:50'],
            'text' => ['required', 'string'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['integer', 'exists:tag,id'],
            'image' => ['nullable','image','mimes:jpeg,png,jpg','max:4096']
        ]);

        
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

            $followersIds = Auth::user()->followers()->pluck('id')->toArray();
            event(new NewPost(Auth::id(), Auth::user()->name, $post->title, $followersIds));
            
            DB::commit();
            return redirect('/')->with('success', 'Post created successfuly.');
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
            'title' => ['required', 'string', 'max:50'],
            'text' => ['required', 'string'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['integer', 'exists:tag,id'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:4096'],
        ]);

        DB::beginTransaction();
        try {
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

                File::deleteFile('post', $post->id);

                $file = $request->file('image');
                $fileName = $file->hashName();
                $file->storeAs('images/post', $fileName, 'Images');

                $post->coverphoto = $fileName;
                $post->save();
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Failed to update post.');
        }

        return redirect()->route('post.show', $post->id)->with('success', 'Post updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        $this->authorize('delete', $post);

        DB::beginTransaction();
        try {
            File::deleteFile('post', $post->id);

            $post->tags()->detach();
            $post->delete();
            
            DB::commit();
        } catch (\Illuminate\Database\QueryException $e) {
            DB::rollBack();
            $msg = $e->getMessage();
            if (stripos($msg, 'prevent_post_deletion_with_interactions') !== false) {
                return redirect()->back()->with('error', 'Cannot delete post: it has comments or votes.');
            }
            throw $e;
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Failed to delete post.');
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
            event(new PostLike($user->id, $user->name, $post->title, $post->author_id));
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