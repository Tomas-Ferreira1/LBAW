@extends('layouts.app')

@section('title', 'Admin Panel')

@section('content')


<div class="container mt-5">
    <div class="card border-0 rounded-4 p-4">

        @include('partials.admin-navbar')

        <h1 class="fw-bold mb-4">User Management</h1>


        @include('partials.admin-search', [
            'action' => route('admin-users.show'),
            'name' => 'search',
            'placeholder' => 'Search users...'
        ])

        <div class="card border-0">
            <div id="users-container" class="card-body p-0">
                @include('partials.admin-users-table', ['users' => $users])
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="{{ asset('js/admin-user.js') }}"></script>
@endpush

