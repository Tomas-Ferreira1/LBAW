<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $sort = $request->query('sort', 'date');

        $query = Post::query();

        $query->where('isactive', 'true');

        $query->with(['author', 'tags'])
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

        $posts = $query->paginate(12)->withQueryString();

        return view('pages.home', compact('posts', 'sort', 'search'));
    }
}
