<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Tag;
use App\Models\UserTag;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TagController extends Controller
{

    public function store(Request $request)
    {
        // Ensure the user is authenticated
        if (!Auth::check()) {
            return back()->with('error', 'You must be logged in to suggest a tag.');
        }

        $user = Auth::user();

        // Validate the tag name
        $validated = $request->validate([
            'name' => 'required|string|max:20',
        ]);

        $tagName = Str::lower($validated['name']);

        // Check if a tag with the same name already exists (case-insensitive)
        $tag = Tag::where('name', 'ILIKE', $tagName)->first();

        if ($tag) {
            // If the tag is already approved, do nothing
            if ($tag->status === 'approved') {
                return back()->with('status', 'This tag already exists.');
            }

            // Check if the user has already suggested this pending tag
            $userSuggested = UserTag::where('user_id', $user->id)->where('tag_id', $tag->id)->exists();

            if ($userSuggested) {
                return back()->with('status', 'You have already suggested this tag.');
            }

            // If the user hasn't suggested it, increment the proposal count and record the suggestion
            DB::transaction(function () use ($tag, $user) {
                $tag->increment('num_times_proposed');
            
                UserTag::create([
                    'user_id' => $user->id,
                    'tag_id' => $tag->id,
                ]);
            });
        }
        else {
            // If the tag doesn't exist, create it as pending and record the user's suggestion
            DB::transaction(function () use ($validated, $user) {
                $formattedName = ucfirst(Str::lower($validated['name']));
                $newTag = Tag::create([
                    'name' => $formattedName,
                    'status' => 'pending',
                    'created_at' => now()
                ]);
    
                UserTag::create([
                    'user_id' => $user->id,
                    'tag_id' => $newTag->id,
                ]);
            });
        }

        return back()->with('success', 'Topic proposed successfully! It is pending approval.');
    }

}
