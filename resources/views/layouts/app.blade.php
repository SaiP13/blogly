<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- SEO Meta Tags -->
    <title>@yield('title', 'Blogly - Write. Share. Inspire.')</title>
    <meta name="description" content="@yield('description', 'Blogly is a modern blogging platform where you can write, share, and inspire others with your stories. Join our community of writers and readers today.')">
    <meta name="keywords" content="@yield('keywords', 'blog, blogging, write, share, inspire, stories, articles, community, writers, readers')">
    <meta name="author" content="Blogly">
    <meta name="robots" content="index, follow">
    <meta name="language" content="English">

    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="@yield('og_title', 'Blogly - Write. Share. Inspire.')">
    <meta property="og:description" content="@yield('og_description', 'Blogly is a modern blogging platform where you can write, share, and inspire others with your stories.')">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="@yield('og_image', asset('images/blogly-og-image.jpg'))">
    <meta property="og:site_name" content="Blogly">

    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('twitter_title', 'Blogly - Write. Share. Inspire.')">
    <meta name="twitter:description" content="@yield('twitter_description', 'Blogly is a modern blogging platform where you can write, share, and inspire others with your stories.')">
    <meta name="twitter:image" content="@yield('twitter_image', asset('images/blogly-og-image.jpg'))">

    <!-- Canonical URL -->
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Structured Data -->
    @yield('structured_data')

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <!-- Custom CSS for Fixed Header -->
    <style>
        /* Ensure fixed header works properly */
        .navbar.fixed-top {
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            right: 0 !important;
            z-index: 1030 !important;
        }

        /* Smooth scrolling for anchor links */
        html {
            scroll-behavior: smooth;
        }

        /* Ensure content doesn't hide behind fixed header */
        body {
            padding-top: 0 !important;
        }

        /* Mobile responsive adjustments */
        @media (max-width: 768px) {
            main {
                padding-top: 70px !important;
            }
        }

        /* Ensure dropdown menus appear above other content */
        .navbar .dropdown-menu {
            z-index: 1040 !important;
        }
    </style>
</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-dark fixed-top" style="background: linear-gradient(135deg, #000000 0%, #764ba2 100%) !important; box-shadow: 0 2px 10px rgba(0,0,0,0.1); min-height: 60px; z-index: 1030;">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center gap-2" href="{{ url('/') }}" title="Blogly - Write. Share. Inspire.">
                    <div class="d-flex flex-column">
                        <span style="font-weight: 700; color: #ffffff; text-shadow: 0 1px 3px rgba(0,0,0,0.3); font-size: 1.5rem;">Blogly</span>
                        <small style="color: #e0e0e0; font-size: 0.7rem; font-weight: 400; line-height: 1;">Write. Share. Inspire.</small>
                    </div>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav me-auto">

                    </ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ms-auto">


                        <!-- Authentication Links -->
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item me-2">
                                    <a class="btn btn-outline-light" href="{{ route('login') }}" style="border-radius: 25px; padding: 8px 20px; font-weight: 600; text-transform: uppercase; border: 2px solid #ffffff;">
                                        <i class="fas fa-sign-in-alt me-1"></i>LOGIN
                                    </a>
                                </li>
                            @endif

                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="btn btn-light" href="{{ route('register') }}" style="border-radius: 25px; padding: 8px 20px; font-weight: 600; text-transform: uppercase; color: #000000;">
                                        <i class="fas fa-user-plus me-1"></i>REGISTER
                                    </a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    @if(Auth::user()->avatar_path)
                                        <img src="{{ asset('storage/'.Auth::user()->avatar_path) }}" alt="Avatar" class="rounded-circle me-2" width="32" height="32" style="object-fit: cover; border: 2px solid #ffffff;" onerror="this.onerror=null; this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMzIiIGhlaWdodD0iMzIiIHZpZXdCb3g9IjAgMCAzMiAzMiIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPGNpcmNsZSBjeD0iMTYiIGN5PSIxNiIgcj0iMTYiIGZpbGw9InVybCgjZ3JhZGllbnQwX2xpbmVhcl8xXzEpIi8+CjxwYXRoIGQ9Ik0xNiAxMkMxOC4yMDkxIDEyIDIwIDEzLjc5MDkgMjAgMTZDMjAgMTguMjA5MSAxOC4yMDkxIDIwIDE2IDIwQzEzLjc5MDkgMjAgMTIgMTguMjA5MSAxMiAxNkMxMiAxMy43OTA5IDEzLjc5MDkgMTIgMTYgMTJaIiBmaWxsPSJ3aGl0ZSIvPgo8ZGVmcz4KPGxpbmVhckdyYWRpZW50IGlkPSJncmFkaWVudDBfbGluZWFyXzFfMSIgeDE9IjAiIHkxPSIwIiB4Mj0iMzIiIHkyPSIzMiIgZ3JhZGllbnRVbml0cz0idXNlclNwYWNlT25Vc2UiPgo8c3RvcCBzdG9wLWNvbG9yPSIjMDAwMDAwIi8+CjxzdG9wIG9mZnNldD0iMSIgc3RvcC1jb2xvcj0iIzc2NGJhMiIvPgo8L2xpbmVhckdyYWRpZW50Pgo8L2RlZnM+Cjwvc3ZnPgo='; this.style.border='2px solid #ffffff';">
                                    @else
                                        <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px; background: linear-gradient(135deg, #000000 0%, #764ba2 100%) !important;">
                                            <i class="fas fa-user text-white" style="font-size: 14px;"></i>
                                        </div>
                                    @endif
                                    <span style="color: #ffffff; font-weight: 500; text-transform: capitalize;">{{ ucwords(strtolower(Auth::user()->name)) }}</span>
                                </a>

                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                        <i class="fas fa-user me-2"></i>My Profile
                                    </a>
                                    <a class="dropdown-item" href="{{ route('posts.create') }}">
                                        <i class="fas fa-plus me-2"></i>Add Blog
                                    </a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        <i class="fas fa-sign-out-alt me-2"></i>{{ __('Logout') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main style="padding-top: 80px; margin-bottom: 0;">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer style="background: linear-gradient(135deg, #000000 0%, #764ba2 100%); color: white; padding: 2rem 0; margin-top: 0;">
            <div class="container">
                <div class="row">
                    <div class="col-md-6">
                        <div class="d-flex flex-column">
                            <h5 style="color: #ffffff; font-weight: 700; margin-bottom: 0.5rem;">Blogly</h5>
                            <p style="color: #e0e0e0; font-size: 0.9rem; margin-bottom: 1rem;">Write. Share. Inspire.</p>
                            <p style="color: #b0b0b0; font-size: 0.85rem; margin-bottom: 0;">
                                A modern blogging platform where writers and readers connect to share stories, ideas, and inspiration.
                            </p>
                        </div>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <div class="d-flex flex-column align-items-md-end">
                            <div class="mb-3">
                                <a href="{{ route('home') }}" class="text-white me-3" style="text-decoration: none;">
                                    <i class="fas fa-home me-1"></i>Home
                                </a>
                                @guest
                                    <a href="{{ route('login') }}" class="text-white me-3" style="text-decoration: none;">
                                        <i class="fas fa-sign-in-alt me-1"></i>Login
                                    </a>
                                    <a href="{{ route('register') }}" class="text-white" style="text-decoration: none;">
                                        <i class="fas fa-user-plus me-1"></i>Register
                                    </a>
                                @else
                                    <a href="{{ route('posts.create') }}" class="text-white me-3" style="text-decoration: none;">
                                        <i class="fas fa-plus me-1"></i>Write Blog
                                    </a>
                                    <a href="{{ route('profile.edit') }}" class="text-white" style="text-decoration: none;">
                                        <i class="fas fa-user me-1"></i>Profile
                                    </a>
                                @endguest
                            </div>
                            <div class="social-links mb-3">
                                <a href="#" class="text-white me-3" style="text-decoration: none; font-size: 1.2rem;" title="Follow us on Facebook">
                                    <i class="fab fa-facebook"></i>
                                </a>
                                <a href="#" class="text-white me-3" style="text-decoration: none; font-size: 1.2rem;" title="Follow us on Twitter">
                                    <i class="fab fa-twitter"></i>
                                </a>
                                <a href="#" class="text-white me-3" style="text-decoration: none; font-size: 1.2rem;" title="Follow us on Instagram">
                                    <i class="fab fa-instagram"></i>
                                </a>
                                <a href="#" class="text-white" style="text-decoration: none; font-size: 1.2rem;" title="Follow us on LinkedIn">
                                    <i class="fab fa-linkedin"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <hr style="border-color: #4a4a4a; margin: 2rem 0 1rem 0;">
                <div class="row">
                    <div class="col-12 text-center">
                        <p style="color: #b0b0b0; font-size: 0.85rem; margin-bottom: 0;">
                            &copy; {{ date('Y') }} Blogly. All rights reserved. |
                            <a href="{{ route('privacy') }}" class="text-white" style="text-decoration: none;">Privacy Policy</a> |
                            <a href="{{ route('terms') }}" class="text-white" style="text-decoration: none;">Terms of Service</a> |
                            <a href="{{ route('contact') }}" class="text-white" style="text-decoration: none;">Contact Us</a>
                        </p>
                    </div>
                </div>
            </div>
        </footer>
    </div>
</body>
</html>
