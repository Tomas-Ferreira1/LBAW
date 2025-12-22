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
        $sort   = $request->query('sort', 'date');
        $singleTag = $request->query('tag');
        $multiTags = $request->query('tags', []);

        $tags = [];

        if (!empty($multiTags)) {
            $tags = $multiTags; 
        } elseif ($singleTag) {
            $tags = [$singleTag];
        }

        $postsQuery = Post::query();

        $postsQuery->withRelations()
            ->when(!empty($tags), fn ($q) => $q->byTags($tags))
            ->FullTextSearch($search)
            ->applySorting($sort, $search);

        $posts = $postsQuery
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return response()->view('partials.posts-list', compact('posts'));
        }

        $tagsList = Tag::approvedTags();

        return view('pages.home', [
            'posts' => $posts,
            'sort'  => $sort,
            'search'=> $search,
            'tags'  => $tagsList,
        ]);
    }
}

