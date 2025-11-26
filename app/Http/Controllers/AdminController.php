<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use App\Models\User;

class AdminController extends Controller
{

    public function show()
    {

        Gate::authorize('access-admin');
        
        $users = User::query()
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('pages.admin', compact('users'));
    }
}