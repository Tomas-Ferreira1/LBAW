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
        $tag = $request->query('tag');

        $postsQuery = Post::query();

        $postsQuery->activeWithRelations()
            ->byTag($request->query('tag'))
            ->FullTextSearch($search)
            ->applySorting($sort, $search);

        $posts = $postsQuery->paginate(10)->withQueryString();

        if ($request->ajax()) {
            return response()->view('partials.posts-list', compact('posts'));
        }

        $tags = Tag::approvedTags();

        return view('pages.home', compact('posts', 'sort', 'search', 'tags'));
    }
}
