@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-8">
        
        <div class="mb-3 d-flex gap-2">
            <a href="{{ route('home', ['sort' => 'popular']) }}" 
               class="btn btn-sm {{ $sort == 'popular' ? 'btn-primary' : 'btn-outline-primary' }} rounded-pill">
               <i class="bi bi-fire"></i> Popular
            </a>
            <a href="{{ route('home', ['sort' => 'date']) }}" 
               class="btn btn-sm {{ $sort == 'date' ? 'btn-primary' : 'btn-outline-primary' }} rounded-pill">
               <i class="bi bi-clock"></i> New
            </a>
        </div>

        @auth    
            <a class="btn btn-primary mb-3" href="{{ route('post.create') }}">Create Post</a>
        @endauth

        @forelse($posts as $post)
            
            @include('partials.post-card', ['post' => $post])

        @empty
            <div class="alert alert-info">
                Não existem posts para apresentar neste momento.
            </div>
        @endforelse
    </div>
</div>
@endsection