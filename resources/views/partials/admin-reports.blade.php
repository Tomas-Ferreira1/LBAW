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

    <td>
        <button 
            class="btn btn-sm btn-primary view-report-btn"
            data-report-id="{{ $report->id }}"
            title="View report details">
            <i class="bi bi-eye-fill"></i>
            View Details
        </button>
    </td>
</tr>