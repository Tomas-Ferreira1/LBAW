<nav class="mb-4">
    <div class="d-flex gap-2">
        <a
            href="{{ route('admin-tags.show') }}"
            class="btn
                {{ request()->routeIs('admin-tags.*')
                    ? 'btn-primary'
                    : 'btn-outline-primary' }}"
        >
            Topic Proposals
        </a>

        <a
            href="{{ route('admin-users.show') }}"
            class="btn
                {{ request()->routeIs('admin-users.*')
                    ? 'btn-primary'
                    : 'btn-outline-primary' }}"
        >
            Users
        </a>

        <a
            href="{{ route('admin-reports.show') }}"
            class="btn
                {{ request()->routeIs('admin-reports.*')
                    ? 'btn-primary'
                    : 'btn-outline-primary' }}"
        >
            Reports
        </a>
    </div>
</nav>
