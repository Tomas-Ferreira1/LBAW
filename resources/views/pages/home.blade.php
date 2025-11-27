@extends('layouts.app')

@section('content')

@include('partials.search')
<div class="row" id="home-page">
    <div class="col-md-8">     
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
        <div class="ms-3 mb-3 mt-2 d-flex gap-2">
            <a href="{{ route('home', ['sort' => 'popular']) }}" class="btn btn-sm...">Popular</a>
            <a href="{{ route('home', ['sort' => 'date']) }}" class="btn btn-sm...">New</a>
        </div>
    @endif

    @auth   
        <a class="btn btn-primary ms-3 mb-3" href="{{ route('post.create') }}">Create Post</a>
    @endauth

    
    <div class="container">
            <div class="row">
                <div class="col-12">
                    <div id="posts-container">
                        @forelse($posts as $post)
                            @include('partials.post-card', ['post' => $post])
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
    </div>
</div>
@endsection