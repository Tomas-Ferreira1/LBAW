<div class="card ms-5 mb-4 shadow-sm border-1 overflow-hidden">
    <div class="row g-0">
        <div class="col-auto bg-light d-flex flex-column align-items-center p-2 border-end" style="width: 200px; min-width: 200px;">
            <img> {{ $post->author->profilepicture }} </img>
            <span class="me-2">Posted by {{ $post->author->name }}</span>
            @if($post->group)
                        <a href="#" class="fw-bold text-decoration-none text-dark me-2">{{ $post->group->name }}</a>
            @endif
        </div>

        <div class="col">
                <h5 class="card-title mb-2">
                    <a href="{{ route('post.show', $post->id) }}" class="text-decoration-none text-dark fw-bold">
                        {{ $post->title }}
                    </a>
                </h5>

                @if($post->tags->count() > 0)
                    <div class="mb-2">
                        @foreach($post->tags as $tag)
                            <a href="{{ route('home', ['tag' => $tag->name]) }}" class="badge rounded-pill bg-light text-secondary border text-decoration-none fw-normal me-1" id="tag_button">
                                {{ $tag->name }}
                            </a>
                        @endforeach
                    </div>
                @endif

                <p class="card-text text-secondary mb-3">
                    {{ Str::limit($post->text, 150) }}
                </p>

                <div class="d-flex align-items-center text-muted small">
                    <a href="{{ route('posts.show', $post->id) }}" class="btn btn-sm btn-light text-secondary rounded-2 me-2">
                        <i class="bi bi-chat-left-text me-1"></i> 
                        {{ $post->comments_count }} Comments
                    </a>
                </div>
                            <button class="btn btn-link text-secondary p-0 text-decoration-none" title="Upvote">
                <i class="bi bi-caret-up-fill fs-4"></i>
                </button>
                
                <span class="fw-bold my-1 text-dark small">{{ $post->rating }}</span>
                
                <button class="btn btn-link text-secondary p-0 text-decoration-none" title="Downvote">
                    <i class="bi bi-caret-down-fill fs-4"></i>
                </button>
            </div>
        </div>
    </div>
</div>