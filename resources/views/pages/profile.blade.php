@extends('layouts.app')

@section('title', $user->name . ' Profile')

@section('content')

<link href="{{ asset('css/profile.css') }}" rel="stylesheet">

<div class="profile-wrapper">

    <div class="profile-card">
        
        @auth
            @if(Auth::id() !== $user->id)
                <div class="btn-pos-top-left">
                    <button class="btn btn-outline-danger btn-icon-square" 
                            title="Report User"
                            data-bs-toggle="modal" 
                            data-bs-target="#reportModal"
                            data-id="{{ $user->id }}" 
                            data-type="user">
                        <i class="bi bi-flag-fill"></i>
                    </button>
                </div>
            @endif
        @endauth

        <div class="btn-pos-top-right">
            @can('update', $user)
                <a href="{{ route('profile.edit', $user)}}" class="btn btn-outline-primary profile-action-btn">
                    <i class="bi bi-pencil-square"></i> Edit Profile
                </a>
            @endcan
            @can('delete', $user)
                <form action="{{ route('profile.delete', $user) }}" method="POST" class="d-inline"
                    onsubmit="return confirm('Are you sure you want to delete this account? This action cannot be undone.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger btn-pill-sm">
                        <i class="bi bi-trash"></i> Delete
                    </button>
                </form>
            @endcan
        </div>


        <img src="{{ $user->getProfilePicture() }}" 
             alt="{{ $user->name }}" 
             class="profile-avatar">


        @can('unfollow', $user)
            <div class="mb-3">
                <form method="POST" action="{{ route('profile.unfollow', $user->id) }}" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger btn-pill-sm px-4">
                        <i class="bi bi-person-fill-x"></i> Unfollow
                    </button>
                </form>
            </div>
        @endcan
        @can('follow', $user)
            <div class="mb-3">
                <form method="POST" action="{{ route('profile.follow', $user->id) }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-primary btn-pill-sm px-4">
                        <i class="bi bi-person-fill-add"></i> Follow
                    </button>
                </form>
            </div>
        @endcan

        <h1 class="mb-2 fw-bold">{{ $user->name }}</h1>
        
        <div class="mb-4">
            <span class="badge bg-success rounded-pill px-3 py-2">
                Reputation: {{ $user->reputation ?? 0 }}
            </span>
        </div>

        <div class="d-flex justify-content-center gap-3">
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

    <hr class="my-5 text-secondary">

    <div class="posts-section">
        <div class="text-center mb-4">
            <h3 class="fw-bold">My Posts</h3>
        </div>

        <div class="posts-list">
            @forelse($posts as $post)
                @can('view', $post)
                    <div class="card mb-3 border shadow-sm">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h4 class="card-title h5 fw-bold mb-0">
                                    @if(!$post->isactive)
                                        [Hidden]
                                    @endif
                                    {{ $post->title }}
                                </h4>
                                <span class="text-muted small">
                                    {{ \Carbon\Carbon::parse($post->datetime)->diffForHumans() }}
                                </span>
                            </div>
                            
                            <p class="card-text text-muted">
                                {{ Str::limit($post->text, 150) }}
                            </p>
                            
                            <div class="text-end mt-3">
                                <a href="{{ route('post.show', $post->id) }}" class="btn btn-sm btn-outline-secondary">Read More</a>
                            </div>
                        </div>
                    </div>
                @endcan
            @empty
                <div class="alert alert-light text-center">
                    <p class="mb-0 text-muted">You haven't posted anything yet.</p>
                </div>
            @endforelse
        </div>
    </div>

</div>
@endsection