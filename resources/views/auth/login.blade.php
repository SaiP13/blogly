@extends('layouts.app')

@section('title', 'Login to Blogly - Join Our Writing Community')
@section('description', 'Login to Blogly and join our community of writers and readers. Access your account to write, share, and inspire others with your stories.')
@section('keywords', 'login, sign in, blogly, writing community, account access, blog platform')

@section('og_title', 'Login to Blogly - Join Our Writing Community')
@section('og_description', 'Login to Blogly and join our community of writers and readers. Access your account to write, share, and inspire others with your stories.')
@section('og_type', 'website')

@section('twitter_title', 'Login to Blogly - Join Our Writing Community')
@section('twitter_description', 'Login to Blogly and join our community of writers and readers. Access your account to write, share, and inspire others with your stories.')

@section('content')
<div class="container-fluid" style="background: linear-gradient(135deg, #000000 0%, #764ba2 100%); min-height: 100vh; padding: 2rem 0; margin-bottom: 0;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card shadow-lg" style="border: none; border-radius: 20px; overflow: hidden;">
                    <div class="card-header" style="background: linear-gradient(135deg, #000000 0%, #764ba2 100%); border: none;">
                        <h1 class="h3 mb-0 text-white text-center">
                            <i class="fas fa-sign-in-alt me-2"></i>Welcome Back
                        </h1>
                    </div>
                    <div class="card-body" style="background: white; padding: 2.5rem;">
                        @if (session('status'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle me-2"></i>{{ session('status') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('login') }}">
                            @csrf

                            <div class="mb-4">
                                <label for="email" class="form-label" style="color: #333; font-weight: 600; font-size: 1.1rem;">
                                    <i class="fas fa-envelope me-2" style="color: #000000;"></i>Email or Mobile
                                </label>
                                <input id="email" type="text" class="form-control @error('email') is-invalid @enderror"
                                       name="email" value="{{ old('email') }}" autofocus
                                       style="border-radius: 15px; border: 2px solid #e9ecef; padding: 1rem; font-size: 1.1rem;"
                                       placeholder="Enter your email or 10-digit mobile number...">
                                @error('email')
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
                                       name="password" autocomplete="current-password"
                                       style="border-radius: 15px; border: 2px solid #e9ecef; padding: 1rem; font-size: 1.1rem;"
                                       placeholder="Enter your password...">
                                @error('password')
                                    <div class="invalid-feedback d-flex align-items-center">
                                        <i class="fas fa-exclamation-triangle me-2" style="color: #dc3545;"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember"
                                           {{ old('remember') ? 'checked' : '' }} style="border-radius: 4px;">
                                    <label class="form-check-label" for="remember" style="color: #333; font-weight: 500;">
                                        <i class="fas fa-user-check me-1" style="color: #000000;"></i>Remember Me
                                    </label>
                                </div>
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-center mt-4">
                                <button type="submit" class="btn"
                                        style="background: linear-gradient(135deg, #000000 0%, #764ba2 100%); color: white; border: none; border-radius: 25px; padding: 12px 40px; font-weight: 600; font-size: 1.1rem;">
                                    <i class="fas fa-sign-in-alt me-2"></i>Login
                                </button>
                            </div>

                            @if (Route::has('password.request'))
                                <div class="text-center mt-3">
                                    <a class="btn btn-link" href="{{ route('password.request') }}"
                                       style="color: #000000; text-decoration: none; font-weight: 500;">
                                        <i class="fas fa-key me-1"></i>Forgot Your Password?
                                    </a>
                                </div>
                            @endif

                            <div class="text-center mt-4 pt-3" style="border-top: 1px solid #e9ecef;">
                                <p class="text-muted mb-0">Don't have an account?</p>
                                <a href="{{ route('register') }}" class="btn btn-outline-secondary mt-2"
                                   style="border-radius: 25px; padding: 8px 25px; font-weight: 600; border-color: #000000; color: #000000;">
                                    <i class="fas fa-user-plus me-2"></i>Create Account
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
