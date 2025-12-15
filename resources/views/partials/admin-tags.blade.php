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
        @if ($tag->status === 'pending')
            <form action="{{ route('admin-tags.approve', $tag->id) }}"
                  method="POST"
                  class="d-inline">
                @csrf
                @method('PATCH')

                <button class="btn btn-sm btn-success"
                        title="Approve tag">
                    <i class="bi bi-check-circle-fill"></i>
                </button>
            </form>

            <form action="{{ route('admin-tags.reject', $tag->id) }}"
                  method="POST"
                  class="d-inline"
                  onsubmit="return confirm('Reject this tag?');">
                @csrf
                @method('DELETE')

                <button class="btn btn-sm btn-danger"
                        title="Reject tag">
                    <i class="bi bi-x-circle-fill"></i>
                </button>
            </form>
        @else
            <span class="text-muted">—</span>
        @endif
    </td>
</tr>
