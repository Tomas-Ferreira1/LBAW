<div class="card mb-3 shadow-sm">
    <div class="row g-0">
        <div class="col-1 bg-light d-flex flex-column align-items-center p-2 border-end">
            <button class="btn btn-sm text-secondary"><i class="bi bi-arrow-up-circle fs-4"></i></button>
            <span class="fw-bold my-1">{{ $post->rating }}</span> <button class="btn btn-sm text-secondary"><i class="bi bi-arrow-down-circle fs-4"></i></button>
        </div>

        <div class="col-11">
            <div class="card-body pb-1">
                <div class="d-flex align-items-center mb-2 small text-muted">
                    @if($post->group)
                        <a href="#" class="fw-bold text-decoration-none text-dark me-2">r/{{ $post->group->name }}</a>
                    @endif
                    <span class="me-2">•</span>
                    <span class="me-2">Posted by u/{{ $post->author->name }}</span>
                    <span>{{ \Carbon\Carbon::parse($post->dateTime)->diffForHumans() }}</span>
                </div>

                <h5 class="card-title">
                    <a href="{{ route('posts.show', $post->id) }}" class="text-decoration-none text-dark">
                        {{ $post->title }}
                    </a>
                </h5>

                @if($post->tags->count() > 0)
                    <div class="mb-2">
                        @foreach($post->tags as $tag)
                            <span class="badge rounded-pill text-bg-secondary me-1">{{ $tag->name }}</span>
                        @endforeach
                    </div>
                @endif

                <p class="card-text text-truncate">
                    {{ Str::limit($post->text, 150) }}
                </p>
            </div>

            <div class="card-footer bg-white border-0 pt-0">
                <a href="{{ route('posts.show', $post->id) }}" class="btn btn-sm btn-light text-secondary">
                    <i class="bi bi-chat-left me-1"></i> 
                    {{ $post->comments_count }} Comments
                </a>
                <button class="btn btn-sm btn-light text-secondary ms-2">
                    <i class="bi bi-share me-1"></i> Share
                </button>
            </div>
        </div>
    </div>
</div>