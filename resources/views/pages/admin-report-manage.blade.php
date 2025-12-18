@extends('layouts.app')

@section('title', 'Admin Panel')

@section('content')
<div class="container mt-5">
    <div class="card border-0 rounded-4 p-4">

        @include('partials.admin-navbar')

        <h1 class="fw-bold mb-4">Report Management</h1>

        @include('partials.admin-search', [
            'action' => route('admin-reports.show'),
            'name' => 'search',
            'placeholder' => 'Search reports...'
        ])

        <div class="card border-0">
            <div id="reports-container" class="card-body p-0">
                @include('partials.admin-reports-table', ['reports' => $reports])
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/admin-report.js') }}"></script>
@endpush