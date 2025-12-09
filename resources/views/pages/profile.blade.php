@extends('layouts.app')

@section('title', '$user->name Profile')

@section('content')

<link href="{{ asset('css/profile.css') }}" rel="stylesheet">

<div class="profile-wrapper">

    <div class="profile-header-card">
        <div class="profile-actions">
            @can('update', $user)
                <a href="{{ route('profile.edit', $user -> id)}}" class="btn btn-outline-primary profile-action-btn">
                    <i class="bi bi-pencil-square"></i> Edit Profile
                </a>
            @endcan
            @can('delete', $user)
                <form action="{{ route('profile.delete', $user->id) }}" method="POST" class="d-inline"
                    onsubmit="return confirm('Are you sure you want to delete this account? This action cannot be undone.');">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-outline-danger profile-action-btn">
                        <i class="bi bi-trash"></i> Delete
                    </button>
                </form>
            @endcan
        </div>
        <img src="{{ $user->getProfilePicture() }}" 
             alt="{{ $user->name }}" 
             class="profile-avatar">

        @can('unfollow', $user)
            <div class="mb-2">
                <form method="POST" action="{{ route('profile.unfollow', $user->id) }}" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger profile-action-btn">
                        <i class="bi bi-person-fill-x"></i> Unfollow
                    </button>
                </form>
            </div>
        @endcan
        @can( 'follow', $user)
            <div class="mb-2">
                <form method="POST" action="{{ route('profile.follow', $user->id) }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-primary profile-action-btn">
                        <i class="bi bi-person-fill-add"></i> Follow
                    </button>
                </form>
            </div>
        @endcan

        <h1 class="mb-2">{{ $user->name }}</h1>
        
        <div class="profile-reputation">
            Reputation: {{ $user->reputation ?? 0 }}
        </div>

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
                        <a href="{{ route('post.show', $post->id) }}" class="btn btn-sm btn-outline-secondary">Read More</a>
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