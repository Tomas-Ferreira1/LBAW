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
                    @elseif(request()->has('tags') && (is_string(request('tags')) || (is_array(request('tags')) && count(request('tags')) === 1)))
                        @php
                            $tag_id = is_array(request('tags')) ? request('tags')[0] : request('tags');
                            $tag = App\Models\Tag::findOrFail($tag_id);
                            $tag_name = $tag ? $tag->name : '';
                            $first_letter = strtoupper(substr($tag_name, 0, 1));
                            $tag = App\Models\Tag::where('name', $tag_name)->first();
                            $isFollowing = Auth::check() && $tag && Auth::user()->followsTags->contains($tag);
                        @endphp
                        <div class="card shadow-sm mb-4">
                            <div class="card-body p-4 text-center">
                                <div class="d-flex align-items-center justify-content-center mb-3">
                                    <div class="d-flex align-items-center justify-content-center rounded-circle bg-primary text-white me-3" style="width: 50px; height: 50px; font-size: 1.5rem;">
                                        {{ $first_letter }}
                                    </div>
                                    <h3 class="mb-0">#{{ $tag_name }}</h3>
                                </div>
                                <div class="d-flex justify-content-center">
                                    <form action="{{ route('tags.toggleFollow') }}" method="POST" class="me-2">
                                        @csrf
                                        <input type="hidden" name="tag_name" value="{{ $tag_name }}">
                                        <button type="submit" class="btn btn-sm {{ $isFollowing ? 'btn-primary' : 'btn-outline-primary' }}">
                                            <i class="bi {{ $isFollowing ? 'bi-bell-fill' : 'bi-bell' }}"></i> {{ $isFollowing ? 'Following' : 'Follow' }}
                                        </button>
                                    </form>
                                    <a href="{{ route('home') }}" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-x-circle"></i> Clear
                                    </a>
                                </div>
                            </div>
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

@include('partials.propose_topic_modal')

@endsection