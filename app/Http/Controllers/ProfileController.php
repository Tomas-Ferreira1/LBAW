<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use App\Models\User;

class ProfileController extends Controller
{
    public function show($id): View
    {
        $user = User::findOrFail($id);
        
        $posts = $user->posts()->orderBy('datetime', 'desc')->get();
        $postsCount = $user->posts()->count();
        $followersCount = $user->followers()->count();
        $followingCount = $user->following()->count();

        return view('pages.profile', [
            'user' => $user,
            'posts' => $posts,
            'postsCount' => $postsCount,
            'followersCount' => $followersCount,
            'followingCount' => $followingCount
        ]);
    }

    public function edit($id): View
    {
        $user = User::findOrFail($id);

        $this->authorize('update', $user);

        return view('pages.edit_profile', ['user' => $user]);
    }

    public function update($id, Request $request)
    {
        $user = User::findOrFail($id);
        
        $this->authorize('update', $user);

        // 1. Validação (Removemos a validação da imagem)
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        // 2. Atualizar Texto
        $user->name = $request->input('name');
        $user->email = $request->input('email');

        // 3. Atualizar Password
        if ($request->filled('password')) {
            $user->password = Hash::make($request->input('password'));
        }

        // (Código de upload de imagem foi removido aqui)

        $user->save();

        return redirect()->route('profile.show', $user->id)->with('status', 'Profile updated successfully!');
    }
}