@extends('layouts.app')

@section('title', 'Join Blogly - Create Your Account Today')
@section('description', 'Join Blogly today and start your writing journey. Create an account to write, share, and inspire others with your stories in our vibrant community.')
@section('keywords', 'register, sign up, join blogly, create account, writing community, blog platform, start writing')

@section('og_title', 'Join Blogly - Create Your Account Today')
@section('og_description', 'Join Blogly today and start your writing journey. Create an account to write, share, and inspire others with your stories in our vibrant community.')
@section('og_type', 'website')

@section('twitter_title', 'Join Blogly - Create Your Account Today')
@section('twitter_description', 'Join Blogly today and start your writing journey. Create an account to write, share, and inspire others with your stories in our vibrant community.')

@section('content')
<div class="container-fluid" style="background: linear-gradient(135deg, #000000 0%, #764ba2 100%); min-height: 100vh; padding: 2rem 0; margin-bottom: 0;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-lg" style="border: none; border-radius: 20px; overflow: hidden;">
                    <div class="card-header" style="background: linear-gradient(135deg, #000000 0%, #764ba2 100%); border: none;">
                        <h1 class="h3 mb-0 text-white text-center">
                            <i class="fas fa-user-plus me-2"></i>Create Your Account
                        </h1>
                    </div>
                    <div class="card-body" style="background: white; padding: 2.5rem;">
                        @if (session('status'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle me-2"></i>{{ session('status') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
                            @csrf

                            <div class="mb-4">
                                <label for="name" class="form-label" style="color: #333; font-weight: 600; font-size: 1.1rem;">
                                    <i class="fas fa-user me-2" style="color: #000000;"></i>Full Name
                                </label>
                                <input id="name" type="text" class="form-control @error('name') is-invalid @enderror"
                                       name="name" value="{{ old('name') }}" autocomplete="name" autofocus
                                       style="border-radius: 15px; border: 2px solid #e9ecef; padding: 1rem; font-size: 1.1rem;"
                                       placeholder="Enter your full name...">
                                @error('name')
                                    <div class="invalid-feedback d-flex align-items-center">
                                        <i class="fas fa-exclamation-triangle me-2" style="color: #dc3545;"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="email" class="form-label" style="color: #333; font-weight: 600; font-size: 1.1rem;">
                                    <i class="fas fa-envelope me-2" style="color: #000000;"></i>Email Address
                                </label>
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                                       name="email" value="{{ old('email') }}" autocomplete="email"
                                       style="border-radius: 15px; border: 2px solid #e9ecef; padding: 1rem; font-size: 1.1rem;"
                                       placeholder="Enter your email address...">
                                @error('email')
                                    <div class="invalid-feedback d-flex align-items-center">
                                        <i class="fas fa-exclamation-triangle me-2" style="color: #dc3545;"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="mobile" class="form-label" style="color: #333; font-weight: 600; font-size: 1.1rem;">
                                    <i class="fas fa-phone me-2" style="color: #000000;"></i>Mobile Number
                                </label>
                                <input id="mobile" type="text" class="form-control @error('mobile') is-invalid @enderror"
                                       name="mobile" value="{{ old('mobile') }}"
                                       style="border-radius: 15px; border: 2px solid #e9ecef; padding: 1rem; font-size: 1.1rem;"
                                       placeholder="Enter your 10-digit mobile number...">
                                <small class="text-muted mt-2 d-block">
                                    <i class="fas fa-info-circle me-1"></i>Must be exactly 10 digits (e.g., 9876543210)
                                </small>
                                @error('mobile')
                                    <div class="invalid-feedback d-flex align-items-center">
                                        <i class="fas fa-exclamation-triangle me-2" style="color: #dc3545;"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="avatar" class="form-label" style="color: #333; font-weight: 600; font-size: 1.1rem;">
                                    <i class="fas fa-camera me-2" style="color: #000000;"></i>Profile Picture (Optional)
                                </label>
                                <div class="input-group">
                                    <input id="avatar" type="file" class="form-control @error('avatar') is-invalid @enderror"
                                           name="avatar" accept="image/*" style="border-radius: 15px; border: 2px solid #e9ecef; padding: 1rem;">
                                    <span class="input-group-text" style="border-radius: 0 15px 15px 0; border: 2px solid #e9ecef; border-left: none; background: #f8f9fa;">
                                        <i class="fas fa-upload" style="color: #000000;"></i>
                                    </span>
                                </div>
                                <small class="text-muted mt-2 d-block">
                                    <i class="fas fa-info-circle me-1"></i>Supported formats: JPG, PNG, GIF. Max size: 2MB
                                </small>
                                @error('avatar')
                                    <div class="invalid-feedback d-flex align-items-center">
                                        <i class="fas fa-exclamation-triangle me-2" style="color: #dc3545;"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label" style="color: #333; font-weight: 600; font-size: 1.1rem;">
                                    <i class="fas fa-lock me-2" style="color: #000000;"></i>Password
                                </label>
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror"
                                       name="password" autocomplete="new-password"
                                       style="border-radius: 15px; border: 2px solid #e9ecef; padding: 1rem; font-size: 1.1rem;"
                                       placeholder="Enter a strong password...">
                                <small class="text-muted mt-2 d-block">
                                    <i class="fas fa-info-circle me-1"></i>Password must be at least 8 characters long
                                </small>
                                @error('password')
                                    <div class="invalid-feedback d-flex align-items-center">
                                        <i class="fas fa-exclamation-triangle me-2" style="color: #dc3545;"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="password-confirm" class="form-label" style="color: #333; font-weight: 600; font-size: 1.1rem;">
                                    <i class="fas fa-lock me-2" style="color: #000000;"></i>Confirm Password
                                </label>
                                <input id="password-confirm" type="password" class="form-control"
                                       name="password_confirmation" autocomplete="new-password"
                                       style="border-radius: 15px; border: 2px solid #e9ecef; padding: 1rem; font-size: 1.1rem;"
                                       placeholder="Confirm your password...">
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-center mt-4">
                                <button type="submit" class="btn"
                                        style="background: linear-gradient(135deg, #000000 0%, #764ba2 100%); color: white; border: none; border-radius: 25px; padding: 12px 40px; font-weight: 600; font-size: 1.1rem;">
                                    <i class="fas fa-user-plus me-2"></i>Create Account
                                </button>
                            </div>

                            <div class="text-center mt-4 pt-3" style="border-top: 1px solid #e9ecef;">
                                <p class="text-muted mb-0">Already have an account?</p>
                                <a href="{{ route('login') }}" class="btn btn-outline-secondary mt-2"
                                   style="border-radius: 25px; padding: 8px 25px; font-weight: 600; border-color: #000000; color: #000000;">
                                    <i class="fas fa-sign-in-alt me-2"></i>Login Here
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
