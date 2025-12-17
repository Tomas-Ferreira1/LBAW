<div class="table-responsive">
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
            @foreach($users as $user)
                @include('partials.admin-users', ['user' => $user])
            @endforeach
        </tbody>
    </table>
</div>

<div class="mt-3">
    {{ $users->links() }}
</div>
