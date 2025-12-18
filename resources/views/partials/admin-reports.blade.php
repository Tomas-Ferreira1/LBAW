<tr>
    <td>
        {{ ucfirst($report->reporttype) }}
    </td>

    <td>
        <a href="{{ route('profile.show', $report->reporter) }}"
           class="text-reset text-decoration-none">
            {{ $report->reporter->name ?? 'Unknown' }}
        </a>
    </td>

    <td>
        @if ($report->reportstatus === 'resolved')
            <span class="badge bg-success">Resolved</span>
        @else
            <span class="badge bg-warning text-dark">Pending</span>
        @endif
    </td>

    <td class="text-nowrap">
        <a href="{{ route('report.show', $report) }}" 
        class="btn btn-sm btn-primary"
        title="View report details">
            <i class="bi bi-eye-fill me-1"></i>
            View Details
        </a>


        @if ($report->reporttype === 'user' && $report->reportedUser)
            <a href="{{ route('profile.show', $report->reportedUser) }}"
            class="btn btn-sm btn-secondary ms-1"
            title="Go to reported user">
                <i class="bi bi-person-fill me-1"></i>
                Go to User
            </a>

        @elseif ($report->reporttype === 'post' && $report->reportedPost)
            <a href="{{ route('post.show', $report->reportedPost) }}"
            class="btn btn-sm btn-secondary ms-1"
            title="Go to reported post">
                <i class="bi bi-file-earmark-text-fill me-1"></i>
                Go to Post
            </a>

        @elseif ($report->reporttype === 'comment' && $report->reportedComment?->post)
            <a href="{{ route('post.show', $report->reportedComment->post) }}#comment-{{ $report->reportedComment->id }}"
            class="btn btn-sm btn-secondary ms-1"
            title="Go to post containing reported comment">
                <i class="bi bi-chat-dots-fill me-1"></i>
                Go to Comment
            </a>
        @endif

    </td>
</tr>
