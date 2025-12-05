@extends('layouts.app')

@section('title', 'Editar Perfil')

@section('content')

@if ($errors->any())
  <div class="alert alert-danger">
    <ul class="mb-0">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

<div class="container">
    <div class="row justify-content-center align-items-center min-vh-75 py-5">
        <div class="col-md-8 col-lg-6">
            
            
            <div class="card shadow-lg border-0 rounded-3">
                
            
                <div class="card-header bg-primary text-white text-center py-4 rounded-top-3">
                    <h3 class="fw-bold mb-0">Edit Profile</h3>
                    <small class="text-white-50">Update your personal information</small>
                </div>

                <div class="card-body p-4">
                    <form method="POST" action="{{ route('profile.update', $user -> id) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        {{-- Name --}}
                        <div class="mb-3">
                            <label for="name" class="form-label fw-bold text-muted small">Name</label>
                            <input type="text" id="name" name="name" 
                                   class="form-control form-control-lg"
                                   value="{{ old('name', $user->name) }}" required>
                        </div>

                        {{-- Email --}}
                        <div class="mb-3">
                            <label for="email" class="form-label fw-bold text-muted small">Email</label>
                            <input type="email" id="email" name="email" 
                                   class="form-control form-control-lg"
                                   value="{{ old('email', $user->email) }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="image" class="form-label">Image</label>
                            <input class="form-control" type="file" id="image" name="image" accept=".jpg, .jpeg, .png">
                            <small class="form-text">Upload a new image if you want to replace the current one. Use .jpg .jpeg or .png files up to 4MB.</small>
                        </div>

                        <hr class="my-4 text-muted">
                        
                        <h5 class="mb-3 text-muted">Change Password <small class="text-muted fw-light">(Optional)</small></h5>

                        {{-- Nova Password --}}
                        <div class="mb-3">
                            <label for="password" class="form-label fw-bold text-muted small">New Password</label>
                            <input type="password" id="password" name="password" 
                                   class="form-control form-control-lg"
                                   autocomplete="new-password"
                                   placeholder="Leave blank to keep current">
                        </div>
                        
                        {{-- Check Password --}}
                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label fw-bold text-muted small">Confirm Password</label>
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                   class="form-control form-control-lg">
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('profile.show', $user -> id) }}" class="btn btn-outline-secondary btn-lg px-4">
                                Cancel
                            </a>
                            <button type="submit" class="btn btn-primary btn-lg px-4 fw-bold">
                                Save Changes
                            </button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection