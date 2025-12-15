<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tag;

class TagController extends Controller
{

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        
    }

    /**
     * Store a newly created resource in storage.
     */

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:tag,name',
        ]);

        Tag::create([
            'name' => $validated['name'],
            'status' => 'pending',
        ]);

        return back()->with('success', 'Topic proposed successfully! It is pending approval.');
    }

}
