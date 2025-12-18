@extends('layouts.app')

@section('title', 'Report Details')

@section('content')

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
            <h1 class="fw-bold">Report: {{ ucfirst($report->reporttype) }}</h1>

            <div class="text-muted">
                By <strong>
                    <a href="{{ route('profile.show', $report->reporter) }}" class="text-decoration-none text-dark">
                        {{ $report->reporter->name ?? 'Unknown' }}
                    </a>
                </strong>
                <span>· {{ \Carbon\Carbon::parse($report->datetime)->format('d M Y, H:i') }}</span>
            </div>
        </div>

        <div class="d-flex gap-2">

            @if ($report->reporttype === 'user' && $report->reportedUser)
                <a href="{{ route('profile.show', $report->reportedUser) }}" 
                   class="btn btn-outline-secondary">
                    <i class="bi bi-person-fill me-1"></i> Go to User
                </a>

            @elseif ($report->reporttype === 'post' && $report->reportedPost)
                <a href="{{ route('post.show', $report->reportedPost) }}" 
                   class="btn btn-outline-secondary">
                    <i class="bi bi-file-earmark-text-fill me-1"></i> Go to Post
                </a>

            @elseif ($report->reporttype === 'comment' && $report->reportedComment?->post)
                <a href="{{ route('post.show', $report->reportedComment->post) }}#comment-{{ $report->reportedComment->id }}" 
                   class="btn btn-outline-secondary">
                    <i class="bi bi-chat-dots-fill me-1"></i> Go to Post
                </a>
            @endif

            {{-- Mark as Resolved --}}
            @if ($report->reportstatus !== 'resolved')
                <form action="{{ route('admin-reports.resolve', $report) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button class="btn btn-success">
                        <i class="bi bi-check-circle-fill me-1"></i> Mark as Resolved
                    </button>
                </form>
            @endif

        </div>
    </div>

    {{-- Report Description --}}
    <div class="mb-4">
        <p class="fs-5">{!! nl2br(e($report->description ?? 'No description provided')) !!}</p>
    </div>

    {{-- Report Status --}}
    <div class="mb-4">
        <span class="fw-semibold">Status: </span>
        @if ($report->reportstatus === 'resolved')
            <span class="badge bg-success">Resolved</span>
        @else
            <span class="badge bg-warning text-dark">Pending</span>
        @endif
    </div>

    {{-- Optional: show related content preview --}}
    @if ($report->reporttype === 'post' && $report->reportedPost)
        <div class="mb-4">
            <h5>Post Preview:</h5>
            <p>{!! nl2br(e(Str::limit($report->reportedPost->text, 300))) !!}</p>
        </div>
    @elseif ($report->reporttype === 'comment' && $report->reportedComment)
        <div class="mb-4">
            <h5>Comment Preview:</h5>
            <p>{!! nl2br(e(Str::limit($report->reportedComment->text, 200))) !!}</p>
        </div>
    @endif

</div>
@endsection
