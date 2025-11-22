@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
<div class="container py-5">
    <div class="row align-items-center">
        
        {{-- Photo Column --}}
        <div class="col-md-4 text-center mb-4 mb-md-0">

            <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=random&size=150" 
                 alt="{{ $user->name }}'s Avatar" 
                 class="rounded-circle img-thumbnail shadow-sm profile-avatar">
        </div>

        {{-- Data Column --}}
        <div class="col-md-8">
            <h1 class="display-5 fw-bold">{{ $user->name }}</h1>
            
            <div class="mb-3">
                <p class="mb-1"><strong>Email:</strong> {{ $user->email }}</p>
                <p><strong>Reputation:</strong> <span class="badge bg-success">{{ $user->reputation ?? 0 }}</span></p>
            </div>
            
            {{-- Stats Grid --}}
            <div class="row text-center text-md-start mb-4">
                <div class="col-4">
                    <div class="p-2 border rounded bg-light">
                        <h5 class="m-0 fw-bold">{{ $postsCount ?? 0 }}</h5>
                        <small class="text-muted">Posts</small>
                    </div>
                </div>
                <div class="col-4">
                    <div class="p-2 border rounded bg-light">
                        <h5 class="m-0 fw-bold">{{ $followersCount ?? 0 }}</h5>
                        <small class="text-muted">Followers</small>
                    </div>
                </div>
                <div class="col-4">
                    <div class="p-2 border rounded bg-light">
                        <h5 class="m-0 fw-bold">{{ $followingCount ?? 0 }}</h5>
                        <small class="text-muted">Following</small>
                    </div>
                </div>
            </div>

            <hr class="my-4">
            
            {{-- Action Button --}}
            <a class="btn btn-primary btn-lg" href="{{ route('profile.edit') }}">
                <i class="bi bi-pencil-square"></i> Edit Profile
            </a>
        </div>
    </div>
</div>
@endsection