@extends('layouts.app')

@section('title', 'Reset Password')

@section('content')
<div class="container">
    <div class="row justify-content-center align-items-center min-vh-75 py-5">
        <div class="col-md-8 col-lg-5">
            
            <div class="card shadow-lg border-0 rounded-3">
                
                <div class="card-header bg-primary text-white text-center py-4 rounded-top-3">
                    <h3 class="fw-bold mb-0">Reset Password</h3>
                    <small class="text-white-50">Enter a new password to secure your account</small>
                </div>

                <div class="card-body p-4">
                    <form method="POST" action="{{ route('password.update') }}">
                        @csrf

                        <input type="hidden" name="email" value="{{ $email }}">
                        <input type="hidden" name="token" value="{{ $token }}">

                        <div class="mb-3">
                            <label for="password" class="form-label fw-bold text-muted small">New Password</label>
                            <input id="password" type="password" 
                                   class="form-control form-control-lg @error('password') is-invalid @enderror" 
                                   name="password" required autocomplete="new-password"
                                   placeholder="••••••••">
                        </div>

                        <div class="mb-4">
                            <label for="password-confirm" class="form-label fw-bold text-muted small">Confirm Password</label>
                            <input id="password-confirm" type="password" 
                                   class="form-control form-control-lg" 
                                   name="password_confirmation" required autocomplete="new-password"
                                   placeholder="••••••••">
                        </div>

                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-primary btn-lg fw-bold">
                                Reset Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
