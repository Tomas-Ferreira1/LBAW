@can('view', $post)
    <div class="card mb-4 shadow-sm border-1 overflow-hidden">
        <div class="row g-0">
            <div
                class="col-auto bg-light d-flex flex-column align-items-center justify-content-center p-3 border-end fixed-aside">
                <a href="{{ route('profile.show', $post->author_id) }}" class="text-decoration-none">
                    <img src="{{ $post->author->getProfilePicture() }}" alt="{{ $post->author->username }}" class="rounded-circle avatar-80 mb-2">
                </a>

                <span class="text-center small mb-2">Posted by<br>
                    <a href="{{ route('profile.show', $post->author) }}" class="text-decoration-none text-dark fw-bold">
                        {{ $post->author->name }}
                    </a>
                </span>
            </div>

            <div class="col">
                <div class="p-3">
                    <h5 class="card-title mb-2">
                        <a href="{{ route('post.show', $post) }}" class="text-decoration-none text-dark fw-bold">
                            @if (!$post->isactive)
                                [Hidden]
                            @endif {{ $post->title }}
                        </a>
                    </h5>

                    @if ($post->tags->count() > 0)
                        <div class="mb-3">
                            @foreach ($post->tags as $tag)
                                <a href="{{ route('home', ['tags[]' => $tag->id]) }}"
                                    class="badge rounded-pill bg-light text-dark border text-decoration-none fw-normal me-1"
                                    id="tag_button_{{ $tag->id }}">
                                    {{ $tag->name }}
                                </a>
                            @endforeach
                        </div>
                    @endif

                    <p class="card-text text-dark mb-3">
                        {{ Str::limit($post->text, 150) }}
                    </p>

                    <div class="d-flex align-items-center justify-content-between">
                        <a href="{{ route('post.show', $post->id) }}" class="btn btn-sm btn-light text-dark rounded-2">
                            <i class="bi bi-chat-left-text me-1"></i>
                            {{ $post->comments_count }}
                        </a>
                        @php
                            $vote = $post
                                ->votes()
                                ->where('user_id', auth()->id())
                                ->first();
                            $userVoteValue = $vote ? (int) $vote->pivot->rating : null;
                        @endphp
                        @auth
                            <div class="d-flex gap-2 mb-4 vote-container" data-post-id="{{ $post->id }}">
                                @can('interact', $post)
                                    <button type="button"
                                        class="btn btn-vote {{ $userVoteValue === 1 ? 'btn-primary' : 'btn-outline-primary' }}"
                                        data-vote="1">
                                        <i class="bi bi-hand-thumbs-up-fill"></i>
                                    </button>
                                @else
                                    <span title="You cannot like your own post">
                                        <button type="button"
                                            class="btn btn-vote disabled {{ $userVoteValue === 1 ? 'btn-primary' : 'btn-outline-primary' }}"
                                            data-vote="1">
                                            <i class="bi bi-hand-thumbs-up-fill"></i>
                                        </button>
                                    </span>
                                @endcan

                                <div
                                    class="bg-primary text-white rounded px-3 py-1 fw-bold d-inline-flex align-items-center rating-display">
                                    {{ $post->rating }}
                                </div>
                                
                                @can('interact', $post)
                                    <button type="button"
                                        class="btn btn-vote {{ $userVoteValue === 0 ? 'btn-primary' : 'btn-outline-primary' }}"
                                        data-vote="0">
                                        <i class="bi bi-hand-thumbs-down-fill"></i>
                                    </button>
                                @else
                                    <span title="You cannot dislike your own post">
                                        <button type="button"
                                            class="btn btn-vote disabled {{ $userVoteValue === 0 ? 'btn-primary' : 'btn-outline-primary' }}"
                                            data-vote="0">
                                            <i class="bi bi-hand-thumbs-down-fill"></i>
                                        </button>
                                    </span>
                                @endcan
                            </div>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>
@endcan