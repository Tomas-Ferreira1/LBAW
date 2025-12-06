@extends('layouts.app')

@section('title', 'Forgot Password')

@section('content')

@if(session('message'))
    <div class="alert {{ session('status') === 'Success!' ? 'alert-success' : 'alert-danger' }}">
        {{ session('message') }}
    </div>
@endif



<div class="container">

    <div class="row justify-content-center align-items-center min-vh-75 py-5">
        <div class="col-md-6 col-lg-4">

            <div class="card shadow-lg border-0 rounded-3">

                <div class="card-header bg-primary text-white text-center py-4 rounded-top-3">
                    <h3 class="fw-bold mb-0">Reset Password</h3>
                    <small class="text-white-50">Enter your email to receive a reset link</small>
                </div>

                <div class="card-body p-4">

                    <form method="POST" action="{{ route('mail.send') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="email" class="form-label fw-bold text-muted small">E-Mail Address</label>
                            <input id="email" type="email"
                                   class="form-control form-control-lg @error('email') is-invalid @enderror"
                                   name="email" required autofocus placeholder="name@example.com">
                        </div>

                        {{-- Submit button --}}
                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-primary btn-lg fw-bold">
                                Send Reset Link
                            </button>
                        </div>

                        {{-- Back to login --}}
                        <div class="text-center">
                            <a class="text-decoration-none small fw-bold" href="{{ route('login') }}">
                                Back to Login
                            </a>
                        </div>

                    </form>
                </div>

            </div>

        </div>
    </div>
</div>
@endsection
