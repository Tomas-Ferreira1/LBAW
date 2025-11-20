@extends('layouts.app')

@section('title', 'Editar Perfil')

@section('content')
<div class="container">
    <h2>Editar Perfil</h2>
    
    {{-- Removemos o enctype="multipart/form-data" pois já não há upload --}}
    <form method="POST" action="{{ route('profile.update') }}">
        @csrf
        @method('PUT')

        {{-- Campo de foto removido --}}

        <label>Nome</label>
        <input type="text" name="name" value="{{ old('name', $user->name) }}" required>

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email', $user->email) }}" required>

        <label>Nova Password (opcional)</label>
        <input type="password" name="password" autocomplete="new-password">
        
        <label>Confirmar Password</label>
        <input type="password" name="password_confirmation">

        <hr>
        <button type="submit">Guardar</button>
        <a class="button button-outline" href="{{ route('profile.show') }}">Cancelar</a>
    </form>
</div>
@endsection