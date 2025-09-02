@extends('layouts.app')

@section('title', 'Create New Blog Post - Blogly')
@section('description', 'Share your story with the world on Blogly. Create engaging blog posts and connect with our community of readers and writers.')
@section('keywords', 'create blog, write blog, new post, blogging, writing, share story, blogly')

@section('og_title', 'Create New Blog Post - Blogly')
@section('og_description', 'Share your story with the world on Blogly. Create engaging blog posts and connect with our community of readers and writers.')
@section('og_type', 'website')

@section('twitter_title', 'Create New Blog Post - Blogly')
@section('twitter_description', 'Share your story with the world on Blogly. Create engaging blog posts and connect with our community of readers and writers.')

@section('content')
<div class="container-fluid" style="background: linear-gradient(135deg, #000000 0%, #764ba2 100%); min-height: 100vh; padding: 2rem 0; margin-bottom: 0;">
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-lg-8">
				<div class="card shadow-lg" style="border: none; border-radius: 20px; overflow: hidden;">
					<div class="card-header" style="background: linear-gradient(135deg, #000000 0%, #764ba2 100%); border: none;">
						<h1 class="h3 mb-0 text-white text-center">
							<i class="fas fa-edit me-2"></i>Create New Blog
						</h1>
					</div>
					<div class="card-body" style="background: white; padding: 2.5rem;">
						@if (session('status'))
							<div class="alert alert-success alert-dismissible fade show" role="alert">
								<i class="fas fa-check-circle me-2"></i>{{ session('status') }}
								<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
							</div>
						@endif

						<form method="POST" action="{{ route('posts.store') }}" enctype="multipart/form-data">
							@csrf

							<div class="mb-4">
								<label class="form-label" style="color: #333; font-weight: 600; font-size: 1.1rem;">
									<i class="fas fa-heading me-2" style="color: #000000;"></i>Blog Title
								</label>
								<input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
									   value="{{ old('title') }}"
									   style="border-radius: 15px; border: 2px solid #e9ecef; padding: 1rem; font-size: 1.1rem;"
									   placeholder="Enter your blog title...">
								                                @error('title')
                                    <div class="invalid-feedback d-flex align-items-center">
                                        <i class="fas fa-exclamation-triangle me-2" style="color: #dc3545;"></i>{{ $message }}
                                    </div>
                                @enderror
							</div>

							<div class="mb-4">
								<label class="form-label" style="color: #333; font-weight: 600; font-size: 1.1rem;">
									<i class="fas fa-align-left me-2" style="color: #000000;"></i>Blog Content
								</label>
								<textarea name="body" rows="8" class="form-control @error('body') is-invalid @enderror"
										  style="border-radius: 15px; border: 2px solid #e9ecef; padding: 1rem; font-size: 1rem; resize: vertical;"
										  placeholder="Write your blog content here...">{{ old('body') }}</textarea>
								                                @error('body')
                                    <div class="invalid-feedback d-flex align-items-center">
                                        <i class="fas fa-exclamation-triangle me-2" style="color: #dc3545;"></i>{{ $message }}
                                    </div>
                                @enderror
							</div>

							<div class="mb-4">
								<label class="form-label" style="color: #333; font-weight: 600; font-size: 1.1rem;">
									<i class="fas fa-image me-2" style="color: #000000;"></i>Featured Image (Optional)
								</label>
								<div class="input-group">
									<input type="file" name="image" class="form-control @error('image') is-invalid @enderror"
										   accept="image/*" style="border-radius: 15px; border: 2px solid #e9ecef; padding: 1rem;">
									<span class="input-group-text" style="border-radius: 0 15px 15px 0; border: 2px solid #e9ecef; border-left: none; background: #f8f9fa;">
										<i class="fas fa-upload" style="color: #000000;"></i>
									</span>
								</div>
								<small class="text-muted mt-2 d-block">
									<i class="fas fa-info-circle me-1"></i>Supported formats: JPG, PNG, GIF. Max size: 2MB
								</small>
								                                @error('image')
                                    <div class="text-danger small mt-2 d-flex align-items-center">
                                        <i class="fas fa-exclamation-triangle me-2" style="color: #dc3545;"></i>{{ $message }}
                                    </div>
                                @enderror
							</div>

							<div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
								<a href="{{ route('home') }}" class="btn btn-outline-secondary me-md-2"
								   style="border-radius: 25px; padding: 12px 30px; font-weight: 600;">
									<i class="fas fa-times me-2"></i>Cancel
								</a>
								<button type="submit" class="btn"
										style="background: linear-gradient(135deg, #000000 0%, #764ba2 100%); color: white; border: none; border-radius: 25px; padding: 12px 30px; font-weight: 600;">
									<i class="fas fa-paper-plane me-2"></i>Publish Blog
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


