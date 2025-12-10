@extends('layouts.app')

@section('title', 'Admin Panel')

@section('content')

<div class="container mt-5">

    <div class="card shadow-lg border-0 rounded-4 p-4">

        <h1 class="fw-bold mb-4">User Management</h1>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <table class="table table-striped mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Reputation</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($users as $user)
                            <tr>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->reputation ?? 0 }}</td>

                                <td>
                                    @if ($user->isadmin)
                                        <span class="badge bg-primary">Admin</span>
                                    @else
                                        <span class="badge bg-secondary">User</span>
                                    @endif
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
                                        <form action="{{ route('admin.block', $user->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button class="btn btn-sm {{ $user->isblocked ? 'btn-success' : 'btn-warning' }}" title="{{ $user->isblocked ? 'Unblock user' : 'Block user' }}">
                                                <i class="bi {{ $user->isblocked ? 'bi-unlock-fill' : 'bi-lock-fill' }}"></i>
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.delete', $user->id) }}" method="POST" class="d-inline"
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
                        @endforeach
                    </tbody>

                </table>
            </div>
        </div>

        <div class="mt-3">
            {{ $users->links() }}
        </div>

    </div>

</div>

@endsection
