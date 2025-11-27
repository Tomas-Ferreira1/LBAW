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

        if ($request->has('tag')) {
            $query->whereHas('tags', function ($q) use ($request) {
                $q->where('name', $request->tag);
            });
        }

        if ($search) {
            $query->fullTextSearch($search);
        } else {
            if ($sort === 'popular') {
                $query->orderBy('rating', 'desc');
            } else {
                $query->orderBy('datetime', 'desc');
            }
        }

        $posts = $query->paginate(12)->withQueryString();

        if ($request->ajax()) {

            return response()->view('partials.posts-list', compact('posts'));
        }

        $tags = Tag::limit(6)->get();


        return view('pages.home', compact('posts', 'sort', 'search', 'tags'));
    }
}
