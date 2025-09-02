@extends('layouts.app')

@section('title', 'Edit Profile - Blogly')
@section('description', 'Update your Blogly profile information, avatar, and account settings. Keep your profile fresh and engaging for our community.')
@section('keywords', 'edit profile, update profile, account settings, blogly profile, user settings')

@section('og_title', 'Edit Profile - Blogly')
@section('og_description', 'Update your Blogly profile information, avatar, and account settings. Keep your profile fresh and engaging for our community.')
@section('og_type', 'website')

@section('twitter_title', 'Edit Profile - Blogly')
@section('twitter_description', 'Update your Blogly profile information, avatar, and account settings. Keep your profile fresh and engaging for our community.')

@section('content')
<div class="container-fluid" style="background: linear-gradient(135deg, #000000 0%, #764ba2 100%); min-height: 100vh; padding: 2rem 0; margin-bottom: 0;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-lg" style="border: none; border-radius: 20px; overflow: hidden;">
                    <div class="card-header" style="background: linear-gradient(135deg, #000000 0%, #764ba2 100%); border: none;">
                        <h1 class="h3 mb-0 text-white text-center">
                            <i class="fas fa-user-edit me-2"></i>Edit My Profile
                        </h1>
                    </div>
                    <div class="card-body" style="background: white; padding: 2.5rem;">
                        @if (session('status'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle me-2"></i>{{ session('status') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="mb-4">
                                <label for="name" class="form-label" style="color: #333; font-weight: 600; font-size: 1.1rem;">
                                    <i class="fas fa-user me-2" style="color: #000000;"></i>Full Name
                                </label>
                                <input id="name" type="text" class="form-control @error('name') is-invalid @enderror"
                                       name="name" value="{{ old('name', Auth::user()->name) }}" required
                                       style="border-radius: 15px; border: 2px solid #e9ecef; padding: 1rem; font-size: 1.1rem;"
                                       placeholder="Enter your full name...">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="email" class="form-label" style="color: #333; font-weight: 600; font-size: 1.1rem;">
                                    <i class="fas fa-envelope me-2" style="color: #000000;"></i>Email Address
                                </label>
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                                       name="email" value="{{ old('email', Auth::user()->email) }}" required
                                       style="border-radius: 15px; border: 2px solid #e9ecef; padding: 1rem; font-size: 1.1rem;"
                                       placeholder="Enter your email address...">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="mobile" class="form-label" style="color: #333; font-weight: 600; font-size: 1.1rem;">
                                    <i class="fas fa-phone me-2" style="color: #000000;"></i>Mobile Number
                                </label>
                                <input id="mobile" type="text" class="form-control @error('mobile') is-invalid @enderror"
                                       name="mobile" value="{{ old('mobile', Auth::user()->mobile) }}"
                                       pattern="\d{10}" maxlength="10" required
                                       style="border-radius: 15px; border: 2px solid #e9ecef; padding: 1rem; font-size: 1.1rem;"
                                       placeholder="Enter your 10-digit mobile number...">
                                @error('mobile')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="avatar" class="form-label" style="color: #333; font-weight: 600; font-size: 1.1rem;">
                                    <i class="fas fa-camera me-2" style="color: #000000;"></i>Profile Picture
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
                                    <div class="text-danger small mt-2">{{ $message }}</div>
                                @enderror
                                @if(Auth::user()->avatar_path)
                                    <div class="mt-3 p-3" style="background: #f8f9fa; border-radius: 15px; border: 2px solid #e9ecef;">
                                        <small class="text-muted d-block mb-2">
                                            <i class="fas fa-image me-1"></i>Current profile picture:
                                        </small>
                                        <img src="{{ asset('storage/'.Auth::user()->avatar_path) }}"
                                             alt="Current avatar" class="rounded-circle" width="60" height="60" style="border: 3px solid #000000;">
                                    </div>
                                @endif
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label" style="color: #333; font-weight: 600; font-size: 1.1rem;">
                                    <i class="fas fa-lock me-2" style="color: #000000;"></i>New Password
                                </label>
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror"
                                       name="password" style="border-radius: 15px; border: 2px solid #e9ecef; padding: 1rem; font-size: 1.1rem;"
                                       placeholder="Enter new password (leave blank to keep current)...">
                                <small class="text-muted mt-2 d-block">
                                    <i class="fas fa-info-circle me-1"></i>Leave blank if you don't want to change your password
                                </small>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="password_confirmation" class="form-label" style="color: #333; font-weight: 600; font-size: 1.1rem;">
                                    <i class="fas fa-lock me-2" style="color: #000000;"></i>Confirm New Password
                                </label>
                                <input id="password_confirmation" type="password" class="form-control"
                                       name="password_confirmation" style="border-radius: 15px; border: 2px solid #e9ecef; padding: 1rem; font-size: 1.1rem;"
                                       placeholder="Confirm your new password...">
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                                <a href="{{ route('home') }}" class="btn btn-outline-secondary me-md-2"
                                   style="border-radius: 25px; padding: 12px 30px; font-weight: 600;">
                                    <i class="fas fa-times me-2"></i>Cancel
                                </a>
                                <button type="submit" class="btn"
                                        style="background: linear-gradient(135deg, #000000 0%, #764ba2 100%); color: white; border: none; border-radius: 25px; padding: 12px 30px; font-weight: 600;">
                                    <i class="fas fa-save me-2"></i>Update Profile
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
