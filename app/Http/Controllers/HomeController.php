<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $sort = $request->query('sort', 'date');

        $query = Post::query();

        $query->where('isactive', 'true');


        $query->with([
            'author',
            'group',
            'tags'
        ]);

        $query->withCount('comments');

        if ($sort === 'popular') {
            $query->orderBy('rating', 'desc');
        } else {
            $query->orderBy('datetime', 'desc');
        }

        $posts = $query->paginate(10)->withQueryString();

        return view('pages.home', compact('posts', 'sort'));
    }
}
