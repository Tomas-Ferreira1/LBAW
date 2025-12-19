@extends('layouts.app')

@section('title', $user->name . ' Profile')

@section('content')

    <div class="container py-5">
        <div class="row g-5">
            <div class="col-lg-4">
                <div class="position-sticky" style="top: 2rem;">

                    <div class="text-center mb-4">
                        <div class="position-relative d-inline-block mb-3">
                            <img src="{{ $user->getProfilePicture() }}" alt="{{ $user->name }}"
                                class="rounded-circle shadow-sm border border-4 border-white"
                                style="width: 150px; height: 150px; object-fit: cover;">

                            @if ($user->isadmin)
                                <span
                                    class="position-absolute bottom-0 end-0 badge bg-warning text-dark border border-white rounded-pill shadow-sm">
                                    Admin
                                </span>
                            @endif
                        </div>

                        <h1 class="h2 fw-bold text-dark mb-1 font-serif">{{ $user->name }}</h1>
                        <p class="text-muted mb-3">{{ $user->email }}</p>

                        <div class="d-flex justify-content-center gap-2 mb-4">
                            <span class="badge bg-primary rounded-pill px-3 py-2 fs-6 shadow-sm">
                                <i class="bi bi-star-fill me-1"></i> {{ $user->reputation ?? 0 }} Rep
                            </span>
                        </div>

                        <div class="d-flex justify-content-center text-center bg-white rounded-3 p-3 mb-4 shadow-sm border">
                            <div class="px-3">
                                <span class="d-block h5 fw-bold mb-0 text-primary">{{ $postsCount ?? 0 }}</span>
                                <small class="text-muted text-uppercase" style="font-size: 0.7rem;">Articles</small>
                            </div>
                            @if (!$user->isDeleted())
                                <div class="px-3 border-start">
                                    <span class="d-block h5 fw-bold mb-0 text-primary">{{ $followersCount ?? 0 }}</span>
                                    <small class="text-muted text-uppercase" style="font-size: 0.7rem;">Followers</small>
                                </div>
                                <div class="px-3 border-start">
                                    <span class="d-block h5 fw-bold mb-0 text-primary">{{ $followingCount ?? 0 }}</span>
                                    <small class="text-muted text-uppercase" style="font-size: 0.7rem;">Following</small>
                                </div>
                            @endif
                        </div>

                        <div class="d-grid gap-2">
                            @auth
                                @if (Auth::id() === $user->id)
                                    @can('update', $user)
                                        <a href="{{ route('profile.edit', $user) }}" class="btn btn-outline-dark">
                                            <i class="bi bi-pencil-square me-2"></i>Edit Profile
                                        </a>
                                    @endcan

                                    @can('delete', $user)
                                        <form action="{{ route('profile.delete', $user) }}" method="POST"
                                            onsubmit="return confirm('Are you sure you want to permanently delete this account?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger w-100">
                                                <i class="bi bi-trash3 me-2"></i>Delete Account
                                            </button>
                                        </form>
                                    @endcan
                                @else
                                    @can('follow', $user)
                                        <form method="POST" action="{{ route('profile.unfollow', $user->id) }}">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-outline-dark w-100">
                                                <i class="bi bi-person-dash me-2"></i>Unfollow
                                            </button>
                                        </form>
                                    @elsecan('unfollow', $user)
                                        <form method="POST" action="{{ route('profile.follow', $user->id) }}">
                                            @csrf
                                            <button type="submit" class="btn btn-primary w-100 shadow-sm">
                                                <i class="bi bi-person-plus me-2"></i>Follow
                                            </button>
                                        </form>
                                    @endcan

                                    @if (!$user->isDeleted())
                                        <button type="button" class="btn btn-outline-danger w-100" data-bs-toggle="modal"
                                            data-bs-target="#reportModal" data-id="{{ $user->id }}" data-type="user">
                                            <i class="bi bi-flag me-2"></i>Report User
                                        </button>
                                    @endif
                                @endif
                            @endauth
                        </div>
                    </div>

                </div>
            </div>

            <div class="col-lg-8">

                <div class="d-flex align-items-center mb-4 pb-2 border-bottom border-2 border-primary">
                    <h3 class="h4 fw-bold text-dark mb-0 font-serif">
                        <i class="bi bi-newspaper me-2 text-primary"></i>Published Articles
                    </h3>
                </div>

                <div class="d-flex flex-column gap-4">
                    @forelse($posts as $post)
                        @can('view', $post)
                            <div class="card border-0 shadow-sm overflow-hidden h-100 bg-white">
                                <div class="card-body p-4">

                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span
                                            class="badge bg-light text-primary border border-primary-subtle rounded-pill text-uppercase"
                                            style="font-size: 0.75rem; letter-spacing: 0.5px;">
                                            News
                                        </span>
                                        <small class="text-muted">
                                            {{ \Carbon\Carbon::parse($post->datetime)->format('F j, Y') }}
                                        </small>
                                    </div>

                                    <h3 class="h4 fw-bold mb-2 font-serif">
                                        <a href="{{ route('post.show', $post->id) }}"
                                            class="text-decoration-none text-dark hover-primary">
                                            @if (!$post->isactive)
                                                [Hidden]
                                            @endif{{ $post->title }}
                                        </a>
                                    </h3>

                                    <p class="text-secondary mb-3">
                                        {{ Str::limit($post->text, 200) }}
                                    </p>

                                    <div class="d-flex align-items-center justify-content-between pt-3 border-top mt-2">
                                        <div class="d-flex gap-3 text-muted small">
                                            <span title="Votes">
                                                <i class="bi bi-hand-thumbs-up me-1"></i> {{ $post->rating }}
                                            </span>
                                            <span title="Comments">
                                                <i class="bi bi-chat me-1"></i> {{ $post->comments()->count() }} comments
                                            </span>
                                        </div>
                                        <a href="{{ route('post.show', $post->id) }}"
                                            class="fw-bold text-primary text-decoration-none small">
                                            Read Full Story <i class="bi bi-arrow-right ms-1"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endcan
                    @empty
                        <div class="text-center py-5 bg-light rounded-3 border border-dashed">
                            <i class="bi bi-journal-x display-4 text-secondary mb-3 opacity-50"></i>
                            <p class="h5 text-muted fw-normal">This reporter hasn't published any news yet.</p>
                        </div>
                    @endforelse
                </div>

            </div>
        </div>
    </div>

@endsection
