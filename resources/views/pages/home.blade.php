@extends('layouts.app')

@section('content')

@include('partials.search')

<div class="container">
    <div class="row" id="home-page">
        <div class="col">     
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">

                <div>
                    @if($search)
                        <div class="alert alert-light border d-flex align-items-center m-0 p-2">
                            <span class="me-3">
                                Results: <strong>"{{ $search }}"</strong>
                            </span>
                            <a href="{{ route('home') }}" class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-x-circle"></i> Clean
                            </a>
                        </div>
                    @else
                        <div class="btn-group" role="group" aria-label="Sort">
                            <a href="{{ route('home', ['sort' => 'popular']) }}" class="btn btn-sm btn-outline-primary {{ $sort == 'popular' ? 'active' : '' }}">Popular</a>
                            <a href="{{ route('home', ['sort' => 'date']) }}" class="btn btn-sm btn-outline-primary {{ $sort == 'date' ? 'active' : '' }}">New</a>
                        </div>
                    @endif
                </div>

                @auth
                    <div class="d-flex gap-2">
                        <a class="btn btn-primary" href="{{ route('post.create') }}">Create Post</a>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#proposeTopicModal">
                            Propose Topic
                        </button>
                    </div>
                @endauth

            </div>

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
    </div>
</div>

@include('partials.propose_topic_modal')

@endsection