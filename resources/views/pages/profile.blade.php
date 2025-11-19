@extends('layouts.app')

@section('title', 'O Meu Perfil')

@section('content')
<div class="container">
    <div class="row">
        {{-- Foto --}}
        <div class="column column-33" style="text-align: center;">
            @if($user->profilePicture)
                <img src="{{ asset('storage/' . $user->profilePicture) }}" alt="Foto" style="width: 150px; height: 150px; border-radius: 50%; object-fit: cover; border: 2px solid #8e44ad;">
            @else
                <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=random" alt="Avatar" style="width: 150px; border-radius: 50%;">
            @endif
        </div>
        {{-- Dados --}}
        <div class="column">
            <h1>{{ $user->name }}</h1>
            <p><strong>Email:</strong> {{ $user->email }}</p>
            <p><strong>Reputação:</strong> {{ $user->reputation ?? 0 }}</p>
            
            {{-- Estatísticas (só funcionam se tiveres dados na BD, senão mostram 0) --}}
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