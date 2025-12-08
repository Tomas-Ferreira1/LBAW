@can('interact', $comment)
    @php
        $userVote = $comment->votes->where('user_id', auth()->id())->first();
    @endphp
    <div class="d-flex gap-2">
        @if ($userVote)
            @if ($userVote->rating) {{-- User has upvoted --}}
                <form action="{{ route('vote.delete', $comment->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="bi bi-hand-thumbs-up-fill"></i>
                    </button>
                </form>
            @else {{-- User has downvoted (can switch to upvote) --}}
                <form action="{{ route('vote.update', $comment->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="vote" value="up">
                    <button type="submit" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-hand-thumbs-up-fill"></i>
                    </button>
                </form>
            @endif
        @else {{-- No vote from user yet --}}
            <form action="{{ route('vote.store') }}" method="POST">
                @csrf
                <input type="hidden" name="id" value="{{ $comment->id }}">
                <input type="hidden" name="type" value="comment">
                <input type="hidden" name="vote" value="up">
                <button type="submit" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-hand-thumbs-up-fill"></i>
                </button>
            </form>
        @endif

        <div class="bg-primary text-white rounded px-2 py-1 fw-bold d-inline-flex align-items-center">
            {{ $comment->rating }}
        </div>

        @if ($userVote)
            @if (!$userVote->rating) {{-- User has downvoted --}}
                <form action="{{ route('vote.delete', $comment->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="bi bi-hand-thumbs-down-fill"></i>
                    </button>
                </form>
            @else {{-- User has upvoted (can switch to downvote) --}}
                <form action="{{ route('vote.update', $comment->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="vote" value="down">
                    <button type="submit" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-hand-thumbs-down-fill"></i>
                    </button>
                </form>
            @endif
        @else {{-- No vote from user yet --}}
            <form action="{{ route('vote.store') }}" method="POST">
                @csrf
                <input type="hidden" name="id" value="{{ $comment->id }}">
                <input type="hidden" name="type" value="comment">
                <input type="hidden" name="vote" value="down">
                <button type="submit" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-hand-thumbs-down-fill"></i>
                </button>
            </form>
        @endif
    </div>
@else
    <div class="d-flex gap-2">
        <button type="button" class="btn btn-outline-primary btn-sm" disabled>
            <i class="bi bi-hand-thumbs-up-fill"></i>
        </button>

        <div class="bg-primary text-white rounded px-2 py-1 fw-bold d-inline-flex align-items-center">
            {{ $comment->rating }}
        </div>

        <button type="button" class="btn btn-outline-primary btn-sm" disabled>
            <i class="bi bi-hand-thumbs-down-fill"></i>
        </button>
    </div>
@endcan
