<div class="table-responsive">
    <table class="table table-striped mb-0">
        <thead class="table-dark">
            <tr>
                <th>Type</th>
                <th>Reported By</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($reports as $report)
                @include('partials.admin-reports', ['report' => $report])
            @endforeach
        </tbody>
    </table>
</div>

<div class="mt-3">
    {{ $reports->links() }}
</div>
