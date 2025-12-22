<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Tag;

class TagController extends Controller
{

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:20',
        ]);

        $tagName = Str::lower($validated['name']);

        $tag = Tag::where('name', 'ILIKE', $tagName)->first();

        if ($tag) {
            if ($tag->status === 'approved') {
                return back()->with('status', 'This tag already exists and is approved.');
            }
            $tag->increment('num_times_proposed');
        }
        else {

            $formattedName = ucfirst(Str::lower($validated['name']));

            Tag::create([
            'name' => $formattedName,
            'status' => 'pending',
            'created_at' => now()
            ]);
        }

        return back()->with('success', 'Topic proposed successfully! It is pending approval.');
    }

}
