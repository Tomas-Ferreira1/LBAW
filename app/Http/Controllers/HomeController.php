<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use App\Models\Post;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $sort = $request->query('sort', 'date');

        $query = Post::query()
            ->where('isactive', 'true')
            ->with(['author', 'tags'])
            ->withCount('comments');


        if ($search) {
            $query->fullTextSearch($search);
        } else {
            if ($sort === 'popular') {
                $query->orderBy('rating', 'desc');
            } else {
                $query->orderBy('datetime', 'desc');
            }
        }

        if ($request->has('tag')) {
            $query->whereHas('tags', function ($q) use ($request) {
                $q->where('name', $request->tag);
            });
        }

        $tags = Tag::limit(6)->get();
        $posts = $query->paginate(12)->withQueryString();

        return view('pages.home', compact('posts', 'sort', 'search', 'tags'));
    }
}
