@extends('layouts.app')

@section('title', 'Blogly - Discover Amazing Stories and Articles')
@section('description', 'Explore a diverse collection of blog posts, stories, and articles on Blogly. Read, engage, and get inspired by our community of writers.')
@section('keywords', 'blog posts, stories, articles, writing, reading, community, inspiration, blogly')

@section('og_title', 'Blogly - Discover Amazing Stories and Articles')
@section('og_description', 'Explore a diverse collection of blog posts, stories, and articles on Blogly. Read, engage, and get inspired by our community of writers.')
@section('og_type', 'website')

@section('twitter_title', 'Blogly - Discover Amazing Stories and Articles')
@section('twitter_description', 'Explore a diverse collection of blog posts, stories, and articles on Blogly. Read, engage, and get inspired by our community of writers.')

@section('structured_data')
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebSite",
  "name": "Blogly",
  "description": "A modern blogging platform where writers and readers connect to share stories, ideas, and inspiration.",
  "url": "{{ url('/') }}",
  "potentialAction": {
    "@type": "SearchAction",
    "target": "{{ url('/') }}?search={search_term_string}",
    "query-input": "required name=search_term_string"
  },
  "publisher": {
    "@type": "Organization",
    "name": "Blogly",
    "url": "{{ url('/') }}"
  }
}
</script>
@endsection

@section('content')
<div class="container-fluid" style="background: linear-gradient(135deg, #000000 0%, #764ba2 100%); min-height: 100vh; padding: 2rem 0; margin-bottom: 0;">
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-lg-6">
				<!-- Main Content -->
				<main role="main">
					@forelse($posts as $post)
					<a href="{{ route('posts.show', $post) }}" class="text-decoration-none">
						<div class="card mb-4 shadow-lg" style="border: none; border-radius: 15px; overflow: hidden; transition: transform 0.3s ease, box-shadow 0.3s ease; cursor: pointer;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 8px 25px rgba(0,0,0,0.15)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(0,0,0,0.1)'">
							<div class="card-body" style="background: white;">
								<h5 class="card-title mb-2" style="color: #333; font-weight: 600; text-transform: uppercase;">{{ $post->title }}</h5>
								<p class="text-muted mb-3" style="font-size: 0.9rem;">by {{ $post->user->name }} • {{ $post->created_at->diffForHumans() }}</p>
								@if($post->image_path)
									<img src="{{ asset('storage/'.$post->image_path) }}" class="img-fluid rounded mb-3" alt="Post image" style="max-height: 300px; object-fit: cover; width: 100%;" onerror="this.style.display='none';">
								@endif
								<p class="card-text" style="color: #555; line-height: 1.6;">{{ Str::limit($post->body, 200) }}</p>
							</div>
							<div class="card-footer" style="background: #f8f9fa; border-top: 1px solid #e9ecef;">
								<div class="d-flex justify-content-between align-items-center">
									<div class="d-flex gap-3">
										@auth
											<form method="POST" action="{{ route('likes.store') }}" class="d-inline" onclick="event.stopPropagation();">
												@csrf
												<input type="hidden" name="post_id" value="{{ $post->id }}">
												<button type="submit" class="btn btn-sm btn-outline-danger" style="border-radius: 20px;">
													<i class="fas fa-heart me-1"></i>{{ $post->likes->count() }} Likes
												</button>
											</form>
										@else
											<span class="btn btn-sm btn-outline-secondary" style="border-radius: 20px;">
												<i class="fas fa-heart me-1"></i>{{ $post->likes->count() }} Likes
											</span>
										@endauth
										<span class="btn btn-sm btn-outline-info" style="border-radius: 20px;">
											<i class="fas fa-comment me-1"></i>{{ $post->comments->count() }} Comments
										</span>
									</div>
									<div class="d-flex gap-2">
										<a target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary" href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->fullUrl()) }}" style="border-radius: 20px;" onclick="event.stopPropagation();">
											<i class="fab fa-facebook me-1"></i>Share
										</a>
										<a target="_blank" rel="noopener" class="btn btn-sm btn-outline-danger" href="https://www.instagram.com/" style="border-radius: 20px;" onclick="event.stopPropagation();">
											<i class="fab fa-instagram me-1"></i>Insta
										</a>
									</div>
								</div>
							</div>
						</div>
					</a>
				@empty
					<div class="text-center py-5">
						<div class="card shadow-lg" style="border: none; border-radius: 15px; background: white;">
							<div class="card-body py-5">
								<h3 class="text-muted">No posts yet.</h3>
								<p class="text-muted">Be the first to share your thoughts!</p>
								@auth
									<a href="{{ route('posts.create') }}" class="btn btn-primary" style="border-radius: 25px; padding: 10px 30px;">Create First Post</a>
								@endauth
							</div>
						</div>
					</div>
				@endforelse
				{{ method_exists($posts, 'links') ? $posts->links() : '' }}
			</div>
		</div>
	</div>
</div>
@endsection
