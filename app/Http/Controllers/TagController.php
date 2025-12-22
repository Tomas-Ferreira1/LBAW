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
        if (!Auth::check()) {
            return back()->with('error', 'You must be logged in to suggest a tag.');
        }

        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:20',
        ]);

        $tagName = Str::lower($validated['name']);

        $tag = Tag::where('name', 'ILIKE', $tagName)->first();

        if ($tag) {
            if ($tag->status === 'approved') {
                return back()->with('status', 'This tag already exists.');
            }

            $userSuggested = UserTag::where('user_id', $user->id)->where('tag_id', $tag->id)->exists();

            if ($userSuggested) {
                return back()->with('status', 'You have already suggested this tag.');
            }

            DB::transaction(function () use ($tag, $user) {
                $tag->increment('num_times_proposed');
            
                UserTag::create([
                    'user_id' => $user->id,
                    'tag_id' => $tag->id,
                ]);
            });
        }
        else {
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
