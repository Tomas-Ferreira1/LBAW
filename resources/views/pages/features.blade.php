@extends('layouts.app')

@section('content')
<div class="container py-5">
    
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold text-primary">Platform Features</h1>
        <p class="lead text-dark col-lg-8 mx-auto">
            Discover what makes NewSync the ultimate collaborative news platform.
            Empowering the community to decide what matters.
        </p>
    </div>

    <div class="row align-items-center mb-5">
        <div class="col-md-6 order-md-2">
        
            <div class="p-5 bg-white rounded-3 text-center shadow-sm border-0 card-journal">
                <i class="bi bi-newspaper display-1 text-primary"></i>
            </div>
        </div>
        <div class="col-md-6 order-md-1">
            <h2 class="h3 fw-bold mb-3 text-dark">Collaborative Journalism</h2>
            <p class="text-secondary">
                Anyone can be a reporter. Submit news items, share links, and bring important stories to light. 
                The content isn't decided by a boardroom, but by users like you.
            </p>
            <ul class="list-unstyled mt-3">
                <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i>Submit news instantly</li>
                <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i>Rich text editing</li>
            </ul>
        </div>
    </div>

    <div class="row align-items-center mb-5">
        <div class="col-md-6">
            <div class="p-5 bg-white rounded-3 text-center shadow-sm border-0 card-journal">
                <i class="bi bi-hand-thumbs-up display-1 text-primary"></i>
            </div>
        </div>
        <div class="col-md-6">
            <h2 class="h3 fw-bold mb-3 text-dark">Democratic Ranking</h2>
            <p class="text-secondary">
                Our voting system ensures the most relevant content rises to the top. 
                Upvote insightful articles and downvote spam. Your reputation grows as the community values your contributions.
            </p>
        </div>
    </div>

    <div class="row g-4 mt-4">
        
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm bg-white card-journal">
                <div class="card-body text-center p-4">
                    {{-- Ícone mudado para sliders (ajustes/personalização) --}}
                    <i class="bi bi-sliders fs-1 text-primary mb-3"></i>
                    <h4 class="h5 fw-bold">Customizable Feed</h4>
                    <p class="card-text text-secondary small">
                        Follow specific authors and subscribe to tags. Build a unique timeline 
                        populated only by the content and topics you care about.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm bg-white card-journal">
                <div class="card-body text-center p-4">
                    <i class="bi bi-chat-dots-fill fs-1 text-primary mb-3"></i>
                    <h4 class="h5 fw-bold">Live Discussions</h4>
                    <p class="card-text text-secondary small">
                        Engage in threaded comments. Debate, discuss, and reply to others in real-time.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm bg-white card-journal">
                <div class="card-body text-center p-4">
                    <i class="bi bi-search fs-1 text-primary mb-3"></i>
                    <h4 class="h5 fw-bold">Advanced Search</h4>
                    <p class="card-text text-secondary small">
                        Find exactly what you are looking for with full-text search, filters, and tag sorting.
                    </p>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection