<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use App\Models\Post;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display the home page with a list of posts, with optional filtering and sorting.
     */
    public function index(Request $request)
    {
        // Get query parameters for search, sort, and tags
        $search = $request->query('search');
        $sort   = $request->query('sort', 'date');
        $singleTag = $request->query('tag');
        $multiTags = $request->query('tags', []);

        $tags = [];

        // Consolidate single and multiple tag filters
        if (!empty($multiTags)) {
            $tags = $multiTags; 
        } elseif ($singleTag) {
            $tags = [$singleTag];
        }

        $postsQuery = Post::query();

        // Build the query for posts
        $postsQuery->withRelations()
            ->when(!empty($tags), fn ($q) => $q->byTags($tags)) // Filter by tags if any are selected
            ->FullTextSearch($search) // Apply full-text search if a search term is provided
            ->applySorting($sort, $search); // Apply sorting logic

        // Paginate the results and preserve query string parameters
        $posts = $postsQuery
            ->paginate(10)
            ->withQueryString();

        // For AJAX requests, return only the posts list partial for dynamic updates
        if ($request->ajax()) {
            return response()->view('partials.posts-list', compact('posts'));
        }

        // Get the list of all approved tags for the filter dropdown
        $tagsList = Tag::approvedTags();

        // Return the full home page view with all necessary data
        return view('pages.home', [
            'posts' => $posts,
            'sort'  => $sort,
            'search'=> $search,
            'tags'  => $tagsList,
        ]);
    }
}

