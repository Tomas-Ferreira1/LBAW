<div class="mb-3">
    <strong>Type:</strong> {{ ucfirst($report->reporttype) }}
</div>

<div class="mb-3">
    <strong>Reported By:</strong>
    <a href="{{ route('profile.show', $report->reporter) }}" class="text-reset text-decoration-none">
        {{ $report->reporter->name ?? 'Unknown' }}
    </a>
</div>

<div class="mb-3">
    <strong>Status:</strong>
    @if ($report->reportstatus === 'resolved')
        <span class="badge bg-success">Resolved</span>
    @else
        <span class="badge bg-warning text-dark">Pending</span>
    @endif
</div>

<div class="mb-3">
    <strong>Description:</strong>
    <p>{{ $report->description }}</p>
</div>

<div class="mb-3">
    <strong>Content Reported:</strong>
    @if($report->reporttype === 'post' && $report->post)
        <a href="{{ route('posts.show', $report->post) }}" class="btn btn-sm btn-outline-primary">
            View Post
        </a>
    @elseif($report->reporttype === 'user' && $report->reportedUser)
        <a href="{{ route('profile.show', $report->reportedUser) }}" class="btn btn-sm btn-outline-primary">
            View User
        </a>
    @elseif($report->reporttype === 'comment' && $report->comment)
        <a href="{{ route('comments.show', $report->comment) }}" class="btn btn-sm btn-outline-primary">
            View Comment
        </a>
    @elseif($report->reporttype === 'group' && $report->group)
        <a href="{{ route('groups.show', $report->group) }}" class="btn btn-sm btn-outline-primary">
            View Group
        </a>
    @else
        <span class="text-muted">Content not found.</span>
    @endif
</div>

<div class="mt-4 d-flex gap-2">
    @if($report->reportstatus === 'pending')
        <form action="{{ route('admin-reports.resolve', $report) }}" method="POST" class="d-inline">
            @csrf
            @method('PATCH')
            <button class="btn btn-success btn-sm">Resolve</button>
        </form>

        <form action="{{ route('admin-reports.reject', $report) }}" method="POST" class="d-inline"
              onsubmit="return confirm('Are you sure you want to reject this report?');">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger btn-sm">Reject</button>
        </form>
    @else
        <span class="text-muted">No actions available.</span>
    @endif
</div>
