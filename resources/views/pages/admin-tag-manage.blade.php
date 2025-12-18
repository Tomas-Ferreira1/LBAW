@extends('layouts.app')

@section('title', 'Admin Panel')

@section('content')

<div class="container mt-5">
    <div class="card border-0 rounded-4 p-4">

        @include('partials.admin-navbar')

        <h1 class="fw-bold mb-4">Topic Proposal Management</h1>

        @include('partials.admin-search', [
            'action' => route('admin-tags.show'),
            'name' => 'search',
            'placeholder' => 'Search tags...'
        ])

        <div class="card border-0">
            <div id="tags-container" class="card-body p-0">
                @include('partials.admin-tags-table', ['tags' => $tags])
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="{{ asset('js/admin-tag.js') }}"></script>
@endpush

