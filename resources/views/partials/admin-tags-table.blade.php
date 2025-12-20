<div class="table-responsive">
    <table class="table table-striped mb-0">
        <thead class="table-dark">
            <tr>
                <th>Name</th>
                <th>Status</th>
                <th>Number of times Proposed</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($tags as $tag)
                @include('partials.admin-tags', ['tag' => $tag])
            @endforeach
        </tbody>
    </table>
</div>

<div class="mt-3">
    {{ $tags->links() }}
</div>
