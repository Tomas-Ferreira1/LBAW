@extends('layouts.app')

@section('title', $post->title)

@section('content')
<div class="container">

    {{-- POST HEADER --}}
    <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
            <h1 class="fw-bold">{{ $post->title }}</h1>

            <div class="text-muted">
                By <strong>{{ $post->author->name }}</strong>
                <span>· {{ \Carbon\Carbon::parse($post->datetime)->format('d M Y, H:i') }}</span>
            </div>

            <div class="mt-1 text-secondary"> 
                Reputation: {{$post->rating}} 
            </div>
        </div>

        <div class="d-flex gap-2">
            
            {{-- REPORT BUTTON --}}
            <button class="btn btn-outline-danger" title="Report Post">
                <i class="bi bi-flag-fill"></i>
            </button>

            {{-- EDIT + DELETE (only author) --}}
            @auth
                @if (auth()->id() === $post->author_id)
                    <a href="#" 
                       class="btn btn-outline-secondary">
                        <i class="bi bi-pencil-square"></i> Edit
                    </a>

                    <form action="#" 
                          method="POST" 
                          onsubmit="return confirm('Are you sure you want to delete this post?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger">
                            <i class="bi bi-trash"></i> Delete
                        </button>
                    </form>
                @endif
            @endauth
        </div>
    </div>

    <div>
        <img src="{{ $post->getCoverPhoto() }}">
    </div>

    {{-- POST TEXT --}}
    <div class="mb-4">
        <p class="fs-5">{!! nl2br(e($post->text)) !!}</p>
    </div>

    {{-- TAGS --}}
    @if ($post->tags->count())
        <div class="mb-4">
            <p class="fw-semibold mb-1">Tags:</p>
            @foreach ($post->tags as $tag)
                <span class="badge bg-secondary">{{ $tag->name }}</span>
            @endforeach
        </div>
    @endif

    {{-- LIKE / DISLIKE BUTTONS --}}
    @auth 
        @if (auth()->id() !== $post->author_id)
            <div class="d-flex gap-2 mb-4">
                <button type="button" class="btn btn-outline-primary">
                    <i class="bi bi-hand-thumbs-up"></i> Like
                </button>

                <button type="button" class="btn btn-outline-primary">
                    <i class="bi bi-hand-thumbs-down"></i> Dislike
                </button>
            </div>
        @endif
    @endauth


    <hr>

    {{-- COMMENTS --}}
    <h3 class="mt-4">Comments ({{ $post->comments->count() }})</h3>

    @forelse ($post->comments as $comment)
        <div class="card mb-3">
            <div class="card-body">

                <p class="mb-1 fw-semibold">{{ $comment->author->name }}</p>
                <p class="text-muted small mb-2">
                    {{ \Carbon\Carbon::parse($comment->datetime)->diffForHumans() }}
                </p>

                <p class="mb-0">{{ $comment->text }}</p>

                <p class="text-secondary mt-2 mb-0"> 
                    Reputation: {{ $comment->rating}} 
                </p>

            </div>
        </div>
    @empty
        <p class="text-muted">No comments yet.</p>
    @endforelse

    {{-- ADD COMMENT FORM --}}
    @auth
        @if (auth()->id() !== $post->author_id)
            <div class="card mt-4">
                <div class="card-body">

                    <h5 class="mb-3">Add a Comment</h5>

                    <form action="#" method="POST">
                        @csrf

                        <div class="mb-3">
                            <textarea 
                                name="text" 
                                class="form-control" 
                                rows="3" 
                                placeholder="Write your comment..." 
                                required></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            Submit Comment
                        </button>
                    </form>
                </div>
            </div>
        @endif
    @else
        <p class="mt-3 text-muted">
            <a href="{{ route('login') }}">Login</a> to comment.
        </p>
    @endauth

</div>
@endsection
