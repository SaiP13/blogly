@extends('layouts.app')

@section('title', 'Privacy Policy - Blogly')
@section('description', 'Learn about how Blogly protects your privacy and handles your personal information. Our commitment to data security and user privacy.')
@section('keywords', 'privacy policy, data protection, user privacy, blogly privacy, information security')

@section('og_title', 'Privacy Policy - Blogly')
@section('og_description', 'Learn about how Blogly protects your privacy and handles your personal information.')
@section('og_type', 'website')

@section('twitter_title', 'Privacy Policy - Blogly')
@section('twitter_description', 'Learn about how Blogly protects your privacy and handles your personal information.')

@section('content')
<div class="container-fluid" style="background: linear-gradient(135deg, #000000 0%, #764ba2 100%); min-height: 100vh; padding: 2rem 0; margin-bottom: 0;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-lg" style="border: none; border-radius: 20px; overflow: hidden;">
                    <div class="card-header" style="background: linear-gradient(135deg, #000000 0%, #764ba2 100%); border: none;">
                        <h1 class="h3 mb-0 text-white text-center">
                            <i class="fas fa-shield-alt me-2"></i>Privacy Policy
                        </h1>
                    </div>
                    <div class="card-body" style="background: white; padding: 2.5rem;">
                        <div class="mb-4">
                            <p class="text-muted">
                                <strong>Last updated:</strong> {{ date('F d, Y') }}
                            </p>
                        </div>

                        <div class="mb-4">
                            <h2 class="h4 mb-3" style="color: #333; font-weight: 600;">
                                <i class="fas fa-info-circle me-2" style="color: #000000;"></i>Introduction
                            </h2>
                            <p style="color: #444; line-height: 1.8;">
                                Welcome to Blogly. This Privacy Policy explains how we collect, use, disclose, and safeguard your information when you visit our website. Please read this privacy policy carefully. If you do not agree with the terms of this privacy policy, please do not access the site.
                            </p>
                        </div>

                        <div class="mb-4">
                            <h2 class="h4 mb-3" style="color: #333; font-weight: 600;">
                                <i class="fas fa-database me-2" style="color: #000000;"></i>Information We Collect
                            </h2>
                            <h3 class="h5 mb-2" style="color: #555;">Personal Information</h3>
                            <p style="color: #444; line-height: 1.8;">
                                We may collect personal information that you voluntarily provide to us when you:
                            </p>
                            <ul style="color: #444; line-height: 1.8;">
                                <li>Register for an account (name, email, mobile number)</li>
                                <li>Create and publish blog posts</li>
                                <li>Upload profile pictures or images</li>
                                <li>Leave comments on posts</li>
                                <li>Contact us for support</li>
                            </ul>
                        </div>

                        <div class="mb-4">
                            <h2 class="h4 mb-3" style="color: #333; font-weight: 600;">
                                <i class="fas fa-cogs me-2" style="color: #000000;"></i>How We Use Your Information
                            </h2>
                            <p style="color: #444; line-height: 1.8;">
                                We use the information we collect to:
                            </p>
                            <ul style="color: #444; line-height: 1.8;">
                                <li>Provide, operate, and maintain our website</li>
                                <li>Improve, personalize, and expand our website</li>
                                <li>Understand and analyze how you use our website</li>
                                <li>Develop new products, services, features, and functionality</li>
                                <li>Communicate with you for customer service and support</li>
                                <li>Send you updates and marketing communications</li>
                            </ul>
                        </div>

                        <div class="mb-4">
                            <h2 class="h4 mb-3" style="color: #333; font-weight: 600;">
                                <i class="fas fa-share-alt me-2" style="color: #000000;"></i>Information Sharing
                            </h2>
                            <p style="color: #444; line-height: 1.8;">
                                We do not sell, trade, or otherwise transfer your personal information to third parties without your consent, except as described in this Privacy Policy. We may share your information in the following circumstances:
                            </p>
                            <ul style="color: #444; line-height: 1.8;">
                                <li>With your explicit consent</li>
                                <li>To comply with legal obligations</li>
                                <li>To protect our rights and safety</li>
                                <li>In connection with a business transfer</li>
                            </ul>
                        </div>

                        <div class="mb-4">
                            <h2 class="h4 mb-3" style="color: #333; font-weight: 600;">
                                <i class="fas fa-lock me-2" style="color: #000000;"></i>Data Security
                            </h2>
                            <p style="color: #444; line-height: 1.8;">
                                We implement appropriate security measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction. However, no method of transmission over the internet or electronic storage is 100% secure.
                            </p>
                        </div>

                        <div class="mb-4">
                            <h2 class="h4 mb-3" style="color: #333; font-weight: 600;">
                                <i class="fas fa-cookie-bite me-2" style="color: #000000;"></i>Cookies
                            </h2>
                            <p style="color: #444; line-height: 1.8;">
                                We use cookies and similar tracking technologies to enhance your experience on our website. You can control cookie settings through your browser preferences.
                            </p>
                        </div>

                        <div class="mb-4">
                            <h2 class="h4 mb-3" style="color: #333; font-weight: 600;">
                                <i class="fas fa-user-edit me-2" style="color: #000000;"></i>Your Rights
                            </h2>
                            <p style="color: #444; line-height: 1.8;">
                                You have the right to:
                            </p>
                            <ul style="color: #444; line-height: 1.8;">
                                <li>Access your personal information</li>
                                <li>Correct inaccurate information</li>
                                <li>Delete your account and data</li>
                                <li>Opt-out of marketing communications</li>
                                <li>Data portability</li>
                            </ul>
                        </div>

                        <div class="mb-4">
                            <h2 class="h4 mb-3" style="color: #333; font-weight: 600;">
                                <i class="fas fa-envelope me-2" style="color: #000000;"></i>Contact Us
                            </h2>
                            <p style="color: #444; line-height: 1.8;">
                                If you have any questions about this Privacy Policy, please contact us:
                            </p>
                            <div class="contact-info" style="background: #f8f9fa; padding: 1.5rem; border-radius: 15px; border-left: 4px solid #000000;">
                                <p class="mb-2" style="color: #333; font-weight: 600;">
                                    <i class="fas fa-user me-2" style="color: #000000;"></i>Sai Praveen
                                </p>
                                <p class="mb-2" style="color: #444;">
                                    <i class="fas fa-envelope me-2" style="color: #000000;"></i>chsai.p13@gmail.com
                                </p>
                                <p class="mb-2" style="color: #444;">
                                    <i class="fas fa-phone me-2" style="color: #000000;"></i>+91 8106355694
                                </p>
                                <p class="mb-0" style="color: #444;">
                                    <i class="fab fa-github me-2" style="color: #000000;"></i><a href="https://github.com/SaiP13" target="_blank" style="color: #000000; text-decoration: none;">github.com/SaiP13</a>
                                </p>
                            </div>
                        </div>

                        <div class="text-center mt-4">
                            <a href="{{ route('home') }}" class="btn" style="background: linear-gradient(135deg, #000000 0%, #764ba2 100%); color: white; border: none; border-radius: 25px; padding: 12px 30px; font-weight: 600;">
                                <i class="fas fa-home me-2"></i>Back to Home
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
