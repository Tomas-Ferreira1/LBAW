@extends('layouts.app')

@section('title', 'O Meu Perfil')

@section('content')
<div class="container">
    <div class="row">
        {{-- Coluna da Foto (Sempre automática agora) --}}
        <div class="column column-33" style="text-align: center;">
            <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=random&size=150" 
                 alt="Avatar" 
                 style="border-radius: 50%; width: 150px; height: 150px;">
        </div>

        {{-- Coluna dos Dados --}}
        <div class="column">
            <h1>{{ $user->name }}</h1>
            <p><strong>Email:</strong> {{ $user->email }}</p>
            <p><strong>Reputação:</strong> {{ $user->reputation ?? 0 }}</p>
            
            <div class="row">
                <div class="column"><strong>{{ $postsCount ?? 0 }}</strong> Posts</div>
                <div class="column"><strong>{{ $followersCount ?? 0 }}</strong> Seguidores</div>
                <div class="column"><strong>{{ $followingCount ?? 0 }}</strong> A Seguir</div>
            </div>

            <hr>
            <a class="button" href="{{ route('profile.edit') }}">Editar Perfil</a>
        </div>
    </div>
</div>
@endsection