<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AdminController extends Controller
{

    public function show()
    {
        if (!auth()->check() || !auth()->user()->isadmin) {
            abort(403, 'Access denied.');
        }

        $users = User::query()
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('pages.admin', compact('users'));
    }
}