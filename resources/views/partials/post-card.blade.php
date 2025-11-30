<div class="card mb-4 shadow-sm border-1 overflow-hidden">
    <div class="row g-0">
        <div class="col-auto bg-light d-flex flex-column align-items-center justify-content-start p-3 border-end fixed-aside">
            <a href="{{ route('profile.show', $post->author_id) }}" class="text-decoration-none">
                {{-- @if($post->author->profilepicture) --}}
                @if (false)
                    <img src="" 
                        alt="{{ substr($post->author->name, 0, 1) }}" 
                        class="d-flex align-items-center justify-content-center rounded-circle mb-2 avatar-80" >
                @else
                    {{-- <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center mb-2 avatar-80">
                        <span class="text-white fs-3">{{ substr($post->author->name, 0, 1) }}</span>
                    </div> --}}
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($post->author->name) }}&background=random&size=150" class="rounded-circle avatar-80 mb-2">
                @endif
            </a>
            
            <span class="text-center small mb-2">Posted by<br>
                <a href="{{ route('profile.show', $post->author_id) }}" class="text-decoration-none text-dark fw-bold">
                    {{ $post->author->name }}
                </a>
            </span>
            
            @if($post->group)
                <a href="#" class="badge bg-primary text-decoration-none mt-1">
                    {{ $post->group->name }}
                </a>
            @endif
        </div>
        
        <div class="col">
            <div class="p-3">
                <h5 class="card-title mb-2">
                    <a href="{{ route('post.show', $post->id) }}" class="text-decoration-none text-dark fw-bold">
                        {{ $post->title }}
                    </a>
                </h5>
                
                @if($post->tags->count() > 0)
                    <div class="mb-3">
                        @foreach($post->tags as $tag)
                            <a href="{{ route('home', ['tag' => $tag->name]) }}" 
                               class="badge rounded-pill bg-light text-secondary border text-decoration-none fw-normal me-1" 
                               id="tag_button_{{ $tag->id }}">
                                {{ $tag->name }}
                            </a>
                        @endforeach
                    </div>
                @endif
                
                <p class="card-text text-secondary mb-3">
                    {{ Str::limit($post->text, 150) }}
                </p>
                
                <div class="d-flex align-items-center justify-content-between">
                    <a href="{{ route('post.show', $post->id) }}" class="btn btn-sm btn-light text-secondary rounded-2">
                        <i class="bi bi-chat-left-text me-1"></i> 
                        {{ $post->comments_count }}
                    </a>
                    @auth
                        <div class="d-flex align-items-center">
                            <button class="btn btn-link text-secondary p-0 text-decoration-none me-1" title="Upvote" hidden>
                                <i class="bi bi-caret-up-fill fs-4"></i>
                            </button>
                        
                            <span class="fw-bold mx-2 text-dark" hidden>{{ $post->rating }}</span>
                        
                            <button class="btn btn-link text-secondary p-0 text-decoration-none ms-1" title="Downvote" hidden>
                                <i class="bi bi-caret-down-fill fs-4"></i>
                            </button>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</div>