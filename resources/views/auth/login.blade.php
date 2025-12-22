@extends('layouts.app')

@section('content')
<div class="container">

    <div class="row justify-content-center align-items-center min-vh-75 py-5">
        <div class="col-md-6 col-lg-4">
            
            
            <div class="card shadow-lg border-0 rounded-3">
                
                <div class="card-header bg-primary text-white text-center py-4 rounded-top-3">
                    <h3 class="fw-bold mb-0">Welcome Back!</h3>
                    <small class="text-white-50">Please sign in to continue</small>
                </div>

                <div class="card-body p-4">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        {{-- Email --}}
                        <div class="mb-3">
                            <label for="email" class="form-label fw-bold text-muted small">E-Mail Address (required)</label>
                            <input id="email" type="email" 
                                   class="form-control form-control-lg @error('email') is-invalid @enderror" 
                                   name="email" value="{{ old('email') }}" 
                                   required autocomplete="email" autofocus
                                   placeholder="name@example.com">

                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        {{-- Password --}}
                        <div class="mb-3">
                            <label for="password" class="form-label fw-bold text-muted small">Password (required)</label>
                            <input id="password" type="password" 
                                   class="form-control form-control-lg @error('password') is-invalid @enderror" 
                                   name="password" required autocomplete="current-password"
                                   placeholder="••••••••">

                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        {{-- Checkbox --}}
                        <div class="mb-4 form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label text-muted small" for="remember">
                                Remember Me
                            </label>
                        </div>

                        
                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-primary btn-lg fw-bold">
                                Login
                            </button>
                        </div>

                        <div class="text-center my-3">
                            <span class="text-muted small">OR</span>
                        </div>

                        <div class="d-grid mb-3">
                            <a href="{{ route('google-auth') }}" class="btn btn-outline-primary btn-lg fw-bold">
                                <i class="bi bi-google me-2"></i> Continue with Google
                            </a>
                        </div>

                        <div class="text-center mb-3">
                            <a class="text-decoration-none small fw-bold" href="{{ route('password.forgot') }}">
                                Forgot Your Password?
                            </a>
                        </div>

                    
                        <div class="text-center">
                            <p class="small text-muted mb-0">Don't have an account? 
                                <a class="text-decoration-none fw-bold" href="{{ route('register') }}">Register</a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection