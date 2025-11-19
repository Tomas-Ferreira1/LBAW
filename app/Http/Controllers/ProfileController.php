<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Mostrar o Perfil do utilizador autenticado.
     */
    public function show(): View
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        // Contagens para as estatísticas (baseadas nas relações do Model User)
        $postsCount = $user->posts()->count();
        $followersCount = $user->followers()->count();
        $followingCount = $user->following()->count();

        return view('pages.profile', [
            'user' => $user,
            'postsCount' => $postsCount,
            'followersCount' => $followersCount,
            'followingCount' => $followingCount
        ]);
    }

    /**
     * Mostrar o formulário de edição.
     */
    public function edit(): View
    {
        $user = Auth::user();
        return view('pages.edit_profile', ['user' => $user]);
    }

    /**
     * Atualizar os dados na base de dados.
     */
    public function update(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // 1. Validação
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
            'profilePicture' => 'nullable|image|max:2048',
        ]);

        // 2. Atualizar Texto
        $user->name = $request->input('name');
        $user->email = $request->input('email');

        // 3. Atualizar Password
        if ($request->filled('password')) {
            $user->password = Hash::make($request->input('password'));
        }

        // 4. Upload da Imagem
        if ($request->hasFile('profilePicture')) {
            if ($user->profilePicture && Storage::disk('public')->exists($user->profilePicture)) {
                Storage::disk('public')->delete($user->profilePicture);
            }

            $path = $request->file('profilePicture')->store('profiles', 'public');
            $user->profilePicture = $path;
        }

        $user->save();

        return redirect()->route('profile.show')->with('status', 'Perfil atualizado com sucesso!');
    }
}