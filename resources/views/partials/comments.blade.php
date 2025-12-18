<script src="{{ asset('js/report_comment.js') }}" defer></script>

<h3 class="mt-4">Comments ({{ $post->comments->count() }})</h3>

@can('interact', $post)
    <div class="card mt-4 mb-4">
        <div class="card-body">

            <h5 class="mb-3">Add a Comment</h5>

            <form action="{{ route('comment.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <textarea 
                        name="text" 
                        class="form-control" 
                        rows="3" 
                        placeholder="Write your comment..." 
                        required></textarea>
                        <input type="hidden" name="post_id" value="{{ $post->id }}">
                        <input type="hidden" name="author_id" value="{{ auth()->id() }}">
                </div>

                <button type="submit" class="btn btn-primary">
                    Submit Comment
                </button>
            </form>
        </div>
    </div>
@else
    @guest
    <p class="mt-3 text-muted">
        <a href="{{ route('login') }}">Login</a> to comment.
    </p>
    @endguest
@endcan

@forelse ($post->comments as $comment)
    @can('view', $comment)
    <div class="card mb-3 position-relative" id="comment-{{ $comment->id }}">
        <div class="card-body">

            <p class="mb-1 fw-semibold">
                <a href="{{ route('profile.show', $comment->author->id) }}" class="text-decoration-none text-dark">
                    @if(!$comment->isactive)
                        [Hidden]
                    @endif
                    {{ $comment->author->name }}
                </a>
            </p>
            <p class="text-muted small mb-2">{{ \Carbon\Carbon::parse($comment->datetime)->diffForHumans() }}</p>

            {{-- Display text --}}
            <div class="comment-display" id="comment-text-{{ $comment->id }}">
                <p class="mb-2">
                    {{ $comment->text }}
                </p>
            </div>

            {{-- Edit form (hidden by default) --}}
            @can('update', $comment)
                <form method="POST" action="{{ route('comment.update', $comment->id) }}" class="comment-edit-form d-none mt-3" id="comment-edit-form-{{ $comment->id }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-2">
                        <textarea name="text" class="form-control" rows="3" required>{{ $comment->text }}</textarea>
                    </div>
                    <div class="d-flex gap-2 mb-2">
                        <button type="submit" class="btn btn-primary btn-sm">Save</button>
                        <button type="button" class="btn btn-secondary btn-sm btn-cancel-edit" data-id="{{ $comment->id }}">Cancel</button>
                    </div>
                </form>
            @endcan

            <div class="position-absolute top-0 end-0 m-2 d-flex gap-2">

                @auth
                    @if(Auth::id() !== $comment->author_id)
                        <button type="button" 
                                class="btn btn-sm btn-outline-danger" 
                                data-bs-toggle="modal" 
                                data-bs-target="#reportCommentModal" 
                                data-id="{{ $comment->id }}"
                                title="Report comment">
                            <i class="bi bi-flag-fill"></i>
                        </button>
                    @endif
                @endauth

                @can('hide', $comment)
                    <form action="{{ route('comment.hide', $comment->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-sm btn-warning" title="Hide comment">
                            <i class="bi bi-eye-slash"></i>
                        </button>
                    </form>
                @endcan
                @can('unhide', $comment)
                    <form action="{{ route('comment.unhide', $comment->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-sm btn-success" title="Unhide comment">
                            <i class="bi bi-eye"></i>
                        </button>
                    </form>
                @endcan

                @can('update', $comment)
                    <button type="button" class="btn btn-primary btn-sm btn-edit-toggle" data-id="{{ $comment->id }}" title="Edit comment">
                        <i class="bi bi-pencil"></i>
                    </button>
                @endcan

                @can('delete', $comment)
                    <form action="{{ route('comment.delete', $comment->id) }}" 
                        method="POST" 
                        onsubmit="return confirm('Are you sure you want to delete this comment?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" title="Delete comment">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                @endcan
            </div>

            @auth
                @include('partials.vote-comment', ['comment' => $comment])
            @endauth
        </div>
    </div>
    @endcan
@empty
    <p class="text-muted">No comments yet.</p>
@endforelse

@include('partials.report_comment_modal')