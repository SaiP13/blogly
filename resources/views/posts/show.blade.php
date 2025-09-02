@extends('layouts.app')

@section('title', $post->title . ' - Blogly')
@section('description', Str::limit(strip_tags($post->body), 160))
@section('keywords', 'blog post, ' . $post->title . ', ' . $post->user->name . ', writing, story, article')

@section('og_title', $post->title . ' - Blogly')
@section('og_description', Str::limit(strip_tags($post->body), 160))
@section('og_type', 'article')
@section('og_image', $post->image_path ? asset('storage/' . $post->image_path) : asset('images/blogly-og-image.jpg'))

@section('twitter_title', $post->title . ' - Blogly')
@section('twitter_description', Str::limit(strip_tags($post->body), 160))
@section('twitter_image', $post->image_path ? asset('storage/' . $post->image_path) : asset('images/blogly-og-image.jpg'))

@section('structured_data')
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BlogPosting",
  "headline": "{{ $post->title }}",
  "description": "{{ Str::limit(strip_tags($post->body), 160) }}",
  "image": "{{ $post->image_path ? asset('storage/' . $post->image_path) : asset('images/blogly-og-image.jpg') }}",
  "author": {
    "@type": "Person",
    "name": "{{ $post->user->name }}"
  },
  "publisher": {
    "@type": "Organization",
    "name": "Blogly",
    "url": "{{ url('/') }}"
  },
  "datePublished": "{{ $post->created_at->toISOString() }}",
  "dateModified": "{{ $post->updated_at->toISOString() }}",
  "mainEntityOfPage": {
    "@type": "WebPage",
    "@id": "{{ url()->current() }}"
  },
  "url": "{{ url()->current() }}"
}
</script>
@endsection

@section('content')
<div class="container-fluid" style="background: linear-gradient(135deg, #000000 0%, #764ba2 100%); min-height: 100vh; padding: 2rem 0; margin-bottom: 0;">
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-lg-8">
				<!-- Main Article -->
				<article itemscope itemtype="https://schema.org/BlogPosting">
					<div class="card mb-4 shadow-lg" style="border: none; border-radius: 20px; overflow: hidden;">
					<div class="card-body" style="background: white; padding: 2.5rem;">
						<div class="d-flex align-items-center mb-3">
							@if($post->user->avatar_path)
								<img src="{{ asset('storage/'.$post->user->avatar_path) }}" alt="Avatar" class="rounded-circle me-3" width="50" height="50">
							@else
								<div class="rounded-circle bg-primary d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
									<i class="fas fa-user text-white" style="font-size: 20px;"></i>
								</div>
							@endif
							<div>
								<h6 class="mb-0" style="color: #333; font-weight: 600;">{{ $post->user->name }}</h6>
								<small class="text-muted">
									<i class="fas fa-calendar-alt me-1"></i>{{ $post->created_at->format('M d, Y') }}
									<i class="fas fa-clock ms-2 me-1"></i>{{ $post->created_at->diffForHumans() }}
								</small>
							</div>
						</div>

						<header>
							<h1 class="h2 mb-4" style="color: #333; font-weight: 700; line-height: 1.3;" itemprop="headline">{{ $post->title }}</h1>
						</header>

						@if($post->image_path)
							<div class="mb-4" style="border-radius: 15px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
								<img src="{{ asset('storage/'.$post->image_path) }}" class="img-fluid" alt="Post image" style="width: 100%; height: auto;" itemprop="image" onerror="this.parentElement.style.display='none';">
							</div>
						@endif

						<div class="post-content" style="color: #444; line-height: 1.8; font-size: 1.1rem; white-space: pre-line;" itemprop="articleBody">{{ $post->body }}</div>
					</div>

					<div class="card-footer" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); border-top: 1px solid #dee2e6; padding: 1.5rem 2.5rem;">
						<div class="d-flex justify-content-between align-items-center mb-3">
							<div class="d-flex gap-3">
								@auth
									<form method="POST" action="{{ route('likes.store') }}" class="d-inline">
										@csrf
										<input type="hidden" name="post_id" value="{{ $post->id }}">
										<button type="submit" class="btn btn-outline-danger" style="border-radius: 25px; padding: 8px 20px;">
											<i class="fas fa-heart me-2"></i>{{ $post->likes->count() }} Likes
										</button>
									</form>
								@else
									<span class="btn btn-outline-secondary" style="border-radius: 25px; padding: 8px 20px;">
										<i class="fas fa-heart me-2"></i>{{ $post->likes->count() }} Likes
									</span>
								@endauth
								<span class="btn btn-outline-info" style="border-radius: 25px; padding: 8px 20px;">
									<i class="fas fa-comments me-2"></i>{{ $post->comments->count() }} Comments
								</span>
							</div>
							<div class="d-flex gap-2">
								<a target="_blank" rel="noopener" class="btn btn-outline-primary" href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->fullUrl()) }}" style="border-radius: 25px; padding: 8px 16px;">
									<i class="fab fa-facebook me-1"></i>Share
								</a>
								<a target="_blank" rel="noopener" class="btn btn-outline-danger" href="https://www.instagram.com/" style="border-radius: 25px; padding: 8px 16px;">
									<i class="fab fa-instagram me-1"></i>Insta
								</a>
								<a target="_blank" rel="noopener" class="btn btn-outline-info" href="https://twitter.com/intent/tweet?url={{ urlencode(request()->fullUrl()) }}&text={{ urlencode($post->title) }}" style="border-radius: 25px; padding: 8px 16px;">
									<i class="fab fa-twitter me-1"></i>Tweet
								</a>
							</div>
						</div>
					</div>
				</div>

				<div class="card shadow-lg" style="border: none; border-radius: 20px; overflow: hidden;">
					<div class="card-header" style="background: linear-gradient(135deg, #000000 0%, #764ba2 100%); border: none;">
						<h2 class="h5 mb-0 text-white">
							<i class="fas fa-comments me-2"></i>Comments ({{ $post->comments->count() }})
						</h2>
					</div>
					<div class="card-body" style="background: white; padding: 2rem;">
						@if($post->comments->count() > 0)
							@foreach($post->comments as $comment)
								<div class="comment-item mb-4 p-3" style="background: #f8f9fa; border-radius: 15px; border-left: 4px solid #000000;">
									<div class="d-flex align-items-center mb-2">
										@if($comment->user->avatar_path)
											<img src="{{ asset('storage/'.$comment->user->avatar_path) }}" alt="Avatar" class="rounded-circle me-2" width="35" height="35">
										@else
											<div class="rounded-circle bg-primary d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px;">
												<i class="fas fa-user text-white" style="font-size: 14px;"></i>
											</div>
										@endif
										<div>
											<h6 class="mb-0" style="color: #333; font-weight: 600;">{{ $comment->user->name }}</h6>
											<small class="text-muted">
												<i class="fas fa-clock me-1"></i>{{ $comment->created_at->diffForHumans() }}
											</small>
										</div>
									</div>
									<p class="mb-0" style="color: #444; line-height: 1.6;">{{ $comment->body }}</p>
								</div>
							@endforeach
						@else
							<div class="text-center py-4">
								<i class="fas fa-comment-slash" style="font-size: 3rem; color: #ccc; margin-bottom: 1rem;"></i>
								<p class="text-muted">No comments yet. Be the first to comment!</p>
							</div>
						@endif

						@auth
							<hr class="my-4">
							<form method="POST" action="{{ route('comments.store') }}">
								@csrf
								<input type="hidden" name="post_id" value="{{ $post->id }}">
								<div class="mb-3">
									<label class="form-label" style="color: #333; font-weight: 600;">
										<i class="fas fa-edit me-1"></i>Add a Comment
									</label>
									<textarea name="body" rows="4" class="form-control" placeholder="Share your thoughts..." required style="border-radius: 15px; border: 2px solid #e9ecef; padding: 1rem; resize: vertical;"></textarea>
								</div>
								<button class="btn" style="background: linear-gradient(135deg, #000000 0%, #764ba2 100%); color: white; border: none; border-radius: 25px; padding: 10px 30px; font-weight: 600;">
									<i class="fas fa-paper-plane me-2"></i>Post Comment
								</button>
							</form>
						@else
							<div class="text-center py-3" style="background: #f8f9fa; border-radius: 15px;">
								<p class="text-muted mb-2">
									<i class="fas fa-lock me-1"></i>Please login to comment
								</p>
								<a href="{{ route('login') }}" class="btn btn-outline-primary" style="border-radius: 25px;">
									<i class="fas fa-sign-in-alt me-1"></i>Login
								</a>
							</div>
						@endauth
					</div>
				</div>
				</article>
		</div>
	</div>
</div>
@endsection


