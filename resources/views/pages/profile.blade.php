@extends('layouts.app')

@section('title', 'My Profile')

@section('content')

<link href="{{ asset('css/profile.css') }}" rel="stylesheet">

<div class="profile-wrapper">

    <div class="profile-header-card">
        
        <div class="profile-actions">
            {{-- Botão Editar --}}
            <a href="{{ route('profile.edit') }}" class="btn btn-outline-primary profile-action-btn">
                <i class="bi bi-pencil-square"></i> Edit Profile
            </a>

            <button type="button" class="btn btn-outline-danger profile-action-btn">
                <i class="bi bi-trash"></i> Delete
            </button>
        </div>

        {{-- User Informations --}}
        <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=random&size=150" 
             alt="{{ $user->name }}" 
             class="profile-avatar">
        
        <h1 class="mb-2">{{ $user->name }}</h1>
        
        <div class="profile-reputation">
            Reputation: {{ $user->reputation ?? 0 }}
        </div>

        {{-- status --}}
        <div class="profile-stats-grid">
            <div class="stat-box">
                <span class="stat-number">{{ $postsCount ?? 0 }}</span>
                <span class="stat-label">Posts</span>
            </div>
            <div class="stat-box">
                <span class="stat-number">{{ $followersCount ?? 0 }}</span>
                <span class="stat-label">Followers</span>
            </div>
            <div class="stat-box">
                <span class="stat-number">{{ $followingCount ?? 0 }}</span>
                <span class="stat-label">Following</span>
            </div>
        </div>
    </div>

    <hr class="profile-separator">

    {{-- MY POSTS --}}
    <div class="posts-section">
        <div class="posts-header">
            <h3>My Posts</h3>
        </div>

        <div class="posts-list">
            @forelse($posts as $post)
                <div class="post-card">
                    <div class="d-flex justify-content-between">
                        <h4 class="post-title">{{ $post->title }}</h4>
                        <span class="post-meta">
                            {{ \Carbon\Carbon::parse($post->datetime)->diffForHumans() }}
                        </span>
                    </div>
                    
                    <p class="text-muted">
                        {{ Str::limit($post->text, 150) }}
                    </p>
                    
                    <div class="text-end mt-3">
                        <a href="{{ route('pages.post', $post->id) }}" class="btn btn-sm btn-outline-secondary">Read More</a>
                    </div>
                </div>
            @empty
                <div class="alert alert-light text-center">
                    <p class="mb-0 text-muted">You haven't posted anything yet.</p>
                </div>
            @endforelse
        </div>
    </div>

</div>
@endsection