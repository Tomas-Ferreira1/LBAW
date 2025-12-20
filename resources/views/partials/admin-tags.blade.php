<tr>
    <td>{{ $tag->name }}</td>

    <td>
        @if ($tag->status === 'approved')
            <span class="badge bg-success">Approved</span>
        @else
            <span class="badge bg-warning text-dark">Pending</span>
        @endif
    </td>

    <td>
        <span class="text-nowrap">
            <i class="bi bi-people-fill text-muted me-1"></i>
            {{ $tag->num_times_proposed }} proposal(s)
        </span>
    </td>

    <td>
        @if ($tag->status === 'pending')
            <form action="{{ route('admin-tags.approve', $tag) }}"
                  method="POST"
                  class="d-inline">
                @csrf
                @method('PATCH')

                <button class="btn btn-sm btn-success"
                        title="Approve tag"
                        aria-label="Approve tag">
                    <i class="bi bi-check-circle-fill me-1"></i>
                    Approve
                </button>
            </form>

            <form action="{{ route('admin-tags.reject', $tag) }}"
                  method="POST"
                  class="d-inline ms-1"
                  onsubmit="return confirm('Reject this tag?');">
                @csrf
                @method('DELETE')

                <button class="btn btn-sm btn-danger"
                        title="Reject tag"
                        aria-label="Reject tag">
                    <i class="bi bi-x-circle-fill me-1"></i>
                    Reject
                </button>
            </form>
        @else
            <span class="text-muted">—</span>
        @endif
    </td>
</tr>
