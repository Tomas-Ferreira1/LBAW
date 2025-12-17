<tr>
    <td>
        <a href="{{ route('profile.show', $user) }}"
        class="text-reset text-decoration-none">
            {{ $user->name }}
        </a>
    </td>
    <td>{{ $user->email }}</td>
    <td>{{ $user->reputation }}</td>

    <td>
        @can('access-admin')
            <span class="badge bg-primary">Admin</span>
        @else
            <span class="badge bg-secondary">User</span>
        @endcan
    </td>

    <td>
        @if ($user->isblocked)
            <span class="badge bg-danger">Blocked</span>
        @else
            <span class="badge bg-success">Active</span>
        @endif
    </td>

    <td>
        @if ($user->id !== auth()->id())
            <form action="{{ route('admin-users.block', $user) }}" method="POST" class="d-inline">
                @csrf
                @method('PATCH')
                <button class="btn btn-sm {{ $user->isblocked ? 'btn-success' : 'btn-warning' }}" 
                        title="{{ $user->isblocked ? 'Unblock user' : 'Block user' }}">
                    <i class="bi {{ $user->isblocked ? 'bi-unlock-fill' : 'bi-lock-fill' }}"></i>
                </button>
            </form>

            <form action="{{ route('admin-users.delete', $user) }}" method="POST" class="d-inline"
                onsubmit="return confirm('Are you sure you want to delete this account? This action cannot be undone.');">
                @csrf
                @method('DELETE')
                <button class="btn btn-sm btn-danger" title="Delete user">
                    <i class="bi bi-trash-fill"></i>
                </button>
            </form>
        @else
            <span class="text-muted">—</span>
        @endif
    </td>
</tr>
