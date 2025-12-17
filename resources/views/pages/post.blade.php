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
                <button class="btn btn-outline-danger" title="Report Post"
                        data-bs-toggle="modal" 
                        data-bs-target="#reportModal"
                        data-id="{{ $post->id }}" 
                        data-type="post">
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

            @can('hide', $post)
                <form action="{{ route('post.hide', $post->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-warning">
                        <i class="bi bi-eye-slash"></i> Hide
                    </button>
                </form>
            @elsecan('unhide', $post)
                <form action="{{ route('post.unhide', $post->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-success">
                        <i class="bi bi-eye"></i> Unhide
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
                <i class="bi bi-hand-thumbs-up-fill"></i> Like
            </button>

            <div class="bg-primary text-white rounded px-3 py-1 fw-bold d-inline-flex align-items-center">
                {{ $post->rating }}
            </div>

            <button type="button" class="btn btn-outline-primary">
                <i class="bi bi-hand-thumbs-down-fill"></i> Dislike
            </button>
        </div>
    @endcan

    <hr>

    @include('partials.comments', ['post' => $post])
</div>
@endsection
