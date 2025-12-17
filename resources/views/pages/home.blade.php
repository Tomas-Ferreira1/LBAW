@extends('layouts.app')

@section('content')

@include('partials.search')
<div class="container">
    <div class="row" id="home-page">
        <div class="col">     
        @if($search)
            <div class="alert alert-light border d-flex justify-content-between align-items-center mb-3">
                <span>
                    Results for: <strong>"{{ $search }}"</strong>
                </span>
                <a href="{{ route('home') }}" class="btn btn-sm btn-outline-danger">
                    <i class="bi bi-x-circle"></i> Clean Search
                </a>
            </div>
        @else
            <div class="mb-2 mt-2 gap-2 btn-group" role="group" aria-label="Sort">
                <a href="{{ route('home', ['sort' => 'popular']) }}" class="btn btn-sm... btn-outline-primary {{ $sort == 'popular' ? 'active' : '' }}">Popular</a>
                <a href="{{ route('home', ['sort' => 'date']) }}" class="btn btn-sm... btn-outline-primary {{ $sort == 'date' ? 'active' : '' }}">New</a>
            </div>
        @endif

        @auth
            <div class="d-flex mb-3 gap-2">
                <a class="btn btn-primary" href="{{ route('post.create') }}">Create Post</a>
                <a class="btn btn-primary" href="{{ route('tag.propose') }}">Propose Topic</a>
            </div>
        @endauth



        <div class="row">
            <div class="col-12">
                <div id="posts-container">
                    @forelse($posts as $post)
                        @can('view', $post)
                            @include('partials.post-card', ['post' => $post])
                        @endcan
                    @empty
                        <div class="alert alert-info">
                            No posts found.
                        </div>
                    @endforelse
                    
                    <div class="d-flex justify-content-center mt-4 mb-5">
                        {{ $posts->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection