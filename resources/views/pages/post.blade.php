@extends('layouts.app')

@section('title', $post->title)

@section('content')

@if (session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
            <h1 class="fw-bold">{{ $post->title }}</h1>

            <div class="text-muted">
                By <strong>
                        <a href="{{ route('profile.show', $post->author->id) }}" class="text-decoration-none text-dark">
                            {{ $post->author->name }}
                        </a>
                    </strong>
                <span>· {{ \Carbon\Carbon::parse($post->datetime)->format('d M Y, H:i') }}</span>
            </div>
        </div>

        <div class="d-flex gap-2">
            
            @can('interact', $post)
                <button class="btn btn-outline-danger" title="Report Post" hidden>
                    <i class="bi bi-flag-fill"></i>
                </button>
            @endcan
            
            @can('update', $post)
                <a href="{{ route('post.edit', $post->id) }}" 
                    class="btn btn-outline-secondary">
                    <i class="bi bi-pencil-square"></i> Edit
                </a>
            @endcan

            @can('delete', $post)
                <form action="{{ route('post.delete', $post->id) }}" 
                    method="POST" 
                    onsubmit="return confirm('Are you sure you want to delete this post?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger">
                        <i class="bi bi-trash"></i> Delete
                    </button>
                </form>
            @endcan
        </div>
    </div>

    <div>
        <img src="{{ $post->getCoverPhoto() }}" class="img-fluid">
    </div>

    <div class="mb-4">
        <p class="fs-5">{!! nl2br(e($post->text)) !!}</p>
    </div>

    @if ($post->tags->count())
        <div class="mb-4">
            <p class="fw-semibold mb-1">Tags:</p>
            @foreach ($post->tags as $tag)
                <span class="badge bg-secondary">{{ $tag->name }}</span>
            @endforeach
        </div>
    @endif

    @can('interact', $post)
        <div class="d-flex gap-2 mb-4">
            <button type="button" class="btn btn-outline-primary">
                <i class="bi bi-hand-thumbs-up"></i> Like
            </button>

            <div class="bg-primary text-white rounded px-3 py-1 fw-bold d-inline-flex align-items-center">
                {{ $post->rating }}
            </div>

            <button type="button" class="btn btn-outline-primary">
                <i class="bi bi-hand-thumbs-down"></i> Dislike
            </button>
        </div>
    @endcan

    <hr>

    <h3 class="mt-4">Comments ({{ $post->comments->count() }})</h3>

    @can('interact', $post)
        <div class="card mt-4 mb-4">
            <div class="card-body">

                <h5 class="mb-3">Add a Comment</h5>

                <form action="{{ route('comment.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <textarea 
                            name="text" 
                            class="form-control" 
                            rows="3" 
                            placeholder="Write your comment..." 
                            required></textarea>
                            <input type="hidden" name="post_id" value="{{ $post->id }}">
                            <input type="hidden" name="author_id" value="{{ auth()->id() }}">
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Submit Comment
                    </button>
                </form>
            </div>
        </div>
    @else
        @guest
        <p class="mt-3 text-muted">
            <a href="{{ route('login') }}">Login</a> to comment.
        </p>
        @endguest
    @endcan

    @forelse ($post->comments as $comment)
        <div class="card mb-3 position-relative" id="comment-{{ $comment->id }}">
            <div class="card-body">

                <p class="mb-1 fw-semibold">
                    <a href="{{ route('profile.show', $comment->author->id) }}" class="text-decoration-none text-dark">
                        {{ $comment->author->name }}
                    </a>
                </p>
                <p class="text-muted small mb-2">{{ \Carbon\Carbon::parse($comment->datetime)->diffForHumans() }}</p>

                {{-- Display text --}}
                <div class="comment-display" id="comment-text-{{ $comment->id }}">
                    <p class="mb-0">{{ $comment->text }}</p>
                    <p class="text-secondary mt-2 mb-0">Reputation: {{ $comment->rating }}</p>
                </div>

                {{-- Edit form (hidden by default) --}}
                @if(auth()->check() && auth()->id() === $comment->author_id)
                <form method="POST" action="{{ route('comment.update', $comment->id) }}" class="comment-edit-form d-none mt-3" id="comment-edit-form-{{ $comment->id }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-2">
                        <textarea name="text" class="form-control" rows="3" required>{{ $comment->text }}</textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-sm">Save</button>
                        <button type="button" class="btn btn-secondary btn-sm btn-cancel-edit" data-id="{{ $comment->id }}">Cancel</button>
                    </div>
                </form>
                @endif

                @if(auth()->check() && auth()->id() === $comment->author_id)
                    <button type="button" class="btn btn-primary btn-sm btn-edit-toggle position-absolute top-0 end-0 m-2" data-id="{{ $comment->id }}" title="Edit comment">
                        <i class="bi bi-pencil"></i>
                    </button>
                @endif

            </div>
        </div>
    @empty
        <p class="text-muted">No comments yet.</p>
    @endforelse
</div>
@endsection
