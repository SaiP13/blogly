@extends('layouts.app')

@section('title', 'README - Blogly Documentation')
@section('description', 'Complete documentation for Blogly - Modern Blogging Platform. Installation guide, features, and usage instructions.')
@section('keywords', 'blogly documentation, installation guide, laravel blog, readme, setup instructions')

@section('content')
<div class="container-fluid" style="background: linear-gradient(135deg, #000000 0%, #764ba2 100%); min-height: 100vh; padding: 2rem 0; margin-bottom: 0;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow-lg" style="border: none; border-radius: 20px; overflow: hidden;">
                    <div class="card-header" style="background: linear-gradient(135deg, #000000 0%, #764ba2 100%); border: none;">
                        <h1 class="h3 mb-0 text-white text-center">
                            <i class="fas fa-book me-2"></i>Blogly Documentation
                        </h1>
                    </div>
                    <div class="card-body" style="background: white; padding: 2.5rem;">

                        <div class="text-center mb-4">
                            <h1 class="display-4 mb-3" style="color: #2c3e50;">📝 Blogly</h1>
                            <h2 class="h4 mb-3" style="color: #7f8c8d;">Modern Blogging Platform</h2>
                            <div class="mb-4">
                                <span class="badge bg-primary me-2">Laravel 10.x</span>
                                <span class="badge bg-success me-2">PHP 8.2+</span>
                                <span class="badge bg-warning me-2">MySQL 8.0+</span>
                                <span class="badge bg-info">Bootstrap 5</span>
                            </div>
                        </div>

                        <div class="alert alert-info" role="alert">
                            <h4 class="alert-heading"><i class="fas fa-info-circle me-2"></i>About the Project</h4>
                            <p><strong>Blogly</strong> is a modern, feature-rich blogging platform built with Laravel that allows users to write, share, and inspire others with their stories. It provides a clean, responsive interface for both writers and readers to connect and engage with content.</p>
                        </div>

                        <div class="text-center mb-4">
                            <h3 style="color: #2c3e50;"><i class="fas fa-images me-2"></i>Application Screenshots</h3>
                            <div class="row">
                                <div class="col-12 mb-3">
                                    <img src="{{ asset('sample/home.png') }}" alt="Blogly Home Page" class="img-fluid rounded shadow" style="max-width: 100%; height: auto;">
                                    <p class="mt-2 text-muted"><em>🏠 Home Page - Browse all active blog posts</em></p>
                                </div>
                            </div>
                        </div>

                        <h2 class="mt-5 mb-4" style="color: #2c3e50;"><i class="fas fa-star me-2"></i>Key Features</h2>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="card h-100" style="border-left: 4px solid #3498db;">
                                    <div class="card-body">
                                        <h5 class="card-title">🚀 Modern UI/UX</h5>
                                        <p class="card-text">Beautiful, responsive design with gradient themes</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="card h-100" style="border-left: 4px solid #e74c3c;">
                                    <div class="card-body">
                                        <h5 class="card-title">📝 Rich Blog Creation</h5>
                                        <p class="card-text">Create and manage blog posts with featured images</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="card h-100" style="border-left: 4px solid #f39c12;">
                                    <div class="card-body">
                                        <h5 class="card-title">🔐 User Authentication</h5>
                                        <p class="card-text">Secure registration and login system</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="card h-100" style="border-left: 4px solid #9b59b6;">
                                    <div class="card-body">
                                        <h5 class="card-title">👤 User Profiles</h5>
                                        <p class="card-text">Customizable user profiles with avatar uploads</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="card h-100" style="border-left: 4px solid #1abc9c;">
                                    <div class="card-body">
                                        <h5 class="card-title">💬 Comments System</h5>
                                        <p class="card-text">Engage with readers through comments</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="card h-100" style="border-left: 4px solid #e67e22;">
                                    <div class="card-body">
                                        <h5 class="card-title">❤️ Like System</h5>
                                        <p class="card-text">Show appreciation for posts</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card mt-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                            <div class="card-body">
                                <h2 class="card-title"><i class="fas fa-user me-2"></i>Author</h2>
                                <h3>Sai Praveen</h3>
                                <p><em>Full Stack Developer & Laravel Enthusiast</em></p>
                                <p><i class="fab fa-github me-2"></i><strong>GitHub:</strong> <a href="https://github.com/SaiP13" class="text-white">@SaiP13</a></p>
                                <p>Sai Praveen is a passionate full-stack developer with expertise in Laravel, PHP, and modern web technologies. This project showcases his skills in building robust, scalable web applications with clean code architecture and user-focused design.</p>
                            </div>
                        </div>

                        <h2 class="mt-5 mb-4" style="color: #2c3e50;"><i class="fas fa-tools me-2"></i>Technology Stack</h2>
                        <div class="row">
                            <div class="col-md-6">
                                <ul class="list-group">
                                    <li class="list-group-item"><strong>Backend:</strong> Laravel 10.x</li>
                                    <li class="list-group-item"><strong>Frontend:</strong> Blade Templates, Bootstrap 5</li>
                                    <li class="list-group-item"><strong>Database:</strong> MySQL 8.0+</li>
                                    <li class="list-group-item"><strong>Server:</strong> Apache/Nginx with PHP 8.2+</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <ul class="list-group">
                                    <li class="list-group-item"><strong>Styling:</strong> Custom CSS with gradients</li>
                                    <li class="list-group-item"><strong>Icons:</strong> Font Awesome 6.0</li>
                                    <li class="list-group-item"><strong>Authentication:</strong> Laravel Breeze</li>
                                    <li class="list-group-item"><strong>File Upload:</strong> Laravel Storage</li>
                                </ul>
                            </div>
                        </div>

                        <h2 class="mt-5 mb-4" style="color: #2c3e50;"><i class="fas fa-download me-2"></i>Installation Guide</h2>

                        <div class="accordion" id="installationAccordion">
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="step1">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1">
                                        Step 1: Clone the Repository
                                    </button>
                                </h2>
                                <div id="collapse1" class="accordion-collapse collapse show" aria-labelledby="step1" data-bs-parent="#installationAccordion">
                                    <div class="accordion-body">
                                        <pre><code>git clone https://github.com/SaiP13/blogly.git
cd blogly</code></pre>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="step2">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">
                                        Step 2: Install Dependencies
                                    </button>
                                </h2>
                                <div id="collapse2" class="accordion-collapse collapse" aria-labelledby="step2" data-bs-parent="#installationAccordion">
                                    <div class="accordion-body">
                                        <pre><code># Install PHP dependencies
composer install

# Install Node.js dependencies
npm install</code></pre>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="step3">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3">
                                        Step 3: Environment Configuration
                                    </button>
                                </h2>
                                <div id="collapse3" class="accordion-collapse collapse" aria-labelledby="step3" data-bs-parent="#installationAccordion">
                                    <div class="accordion-body">
                                        <pre><code># Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate</code></pre>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="step4">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4" aria-expanded="false" aria-controls="collapse4">
                                        Step 4: Database Setup
                                    </button>
                                </h2>
                                <div id="collapse4" class="accordion-collapse collapse" aria-labelledby="step4" data-bs-parent="#installationAccordion">
                                    <div class="accordion-body">
                                        <p><strong>1. Create Database:</strong></p>
                                        <pre><code>CREATE DATABASE blogly;</code></pre>
                                        <p><strong>2. Configure Database</strong> in <code>.env</code>:</p>
                                        <pre><code>DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=blogly
DB_USERNAME=your_username
DB_PASSWORD=your_password</code></pre>
                                        <p><strong>3. Run Migrations:</strong></p>
                                        <pre><code>php artisan migrate</code></pre>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="step5">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse5" aria-expanded="false" aria-controls="collapse5">
                                        Step 5: Storage Setup
                                    </button>
                                </h2>
                                <div id="collapse5" class="accordion-collapse collapse" aria-labelledby="step5" data-bs-parent="#installationAccordion">
                                    <div class="accordion-body">
                                        <pre><code># Create storage link for file uploads
php artisan storage:link

# Set proper permissions (Linux/Mac)
chmod -R 755 storage/
chmod -R 755 bootstrap/cache/</code></pre>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="step6">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse6" aria-expanded="false" aria-controls="collapse6">
                                        Step 6: Start the Application
                                    </button>
                                </h2>
                                <div id="collapse6" class="accordion-collapse collapse" aria-labelledby="step6" data-bs-parent="#installationAccordion">
                                    <div class="accordion-body">
                                        <pre><code># Start Laravel development server
php artisan serve</code></pre>
                                        <div class="alert alert-success mt-3">
                                            <strong>Access the Application:</strong> <a href="http://127.0.0.1:8000" class="alert-link">http://127.0.0.1:8000</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-success mt-4" role="alert">
                            <h4 class="alert-heading"><i class="fas fa-check-circle me-2"></i>Ready to Use!</h4>
                            <p>Your Blogly application is now ready! You can:</p>
                            <ul class="mb-0">
                                <li>Browse existing blog posts</li>
                                <li>Register a new account</li>
                                <li>Create and manage your own blog posts</li>
                                <li>Upload images and customize your profile</li>
                            </ul>
                        </div>

                        <h2 class="mt-5 mb-4" style="color: #2c3e50;"><i class="fas fa-images me-2"></i>More Screenshots</h2>
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <div class="card">
                                    <img src="{{ asset('sample/signup.png') }}" class="card-img-top" alt="Sign Up Page">
                                    <div class="card-body">
                                        <h5 class="card-title">🔐 User Registration</h5>
                                        <p class="card-text">Secure user registration with validation</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <div class="card">
                                    <img src="{{ asset('sample/login.png') }}" class="card-img-top" alt="Login Page">
                                    <div class="card-body">
                                        <h5 class="card-title">🔑 User Login</h5>
                                        <p class="card-text">Clean and secure login interface</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <div class="card">
                                    <img src="{{ asset('sample/add-blog.png') }}" class="card-img-top" alt="Add Blog Page">
                                    <div class="card-body">
                                        <h5 class="card-title">✍️ Create Blog Post</h5>
                                        <p class="card-text">Rich text editor with image upload</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <div class="card">
                                    <img src="{{ asset('sample/myprofile.png') }}" class="card-img-top" alt="Profile Page">
                                    <div class="card-body">
                                        <h5 class="card-title">👤 User Profile</h5>
                                        <p class="card-text">Manage personal information and avatar</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <div class="card">
                                    <img src="{{ asset('sample/comments.png') }}" class="card-img-top" alt="Comments System">
                                    <div class="card-body">
                                        <h5 class="card-title">💬 Comments System</h5>
                                        <p class="card-text">Engage with readers and build community</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <div class="card">
                                    <img src="{{ asset('sample/contact-us.png') }}" class="card-img-top" alt="Contact Page">
                                    <div class="card-body">
                                        <h5 class="card-title">📞 Contact Us</h5>
                                        <p class="card-text">Professional contact page</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="text-center mt-5">
                            <a href="{{ route('home') }}" class="btn btn-primary btn-lg me-3">
                                <i class="fas fa-home me-2"></i>Go to Blogly
                            </a>
                            <a href="https://github.com/SaiP13/blogly" class="btn btn-outline-primary btn-lg" target="_blank">
                                <i class="fab fa-github me-2"></i>View on GitHub
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
