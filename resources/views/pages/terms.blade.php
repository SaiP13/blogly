@extends('layouts.app')

@section('title', 'Terms of Service - Blogly')
@section('description', 'Read Blogly\'s Terms of Service to understand the rules and guidelines for using our blogging platform. Your agreement with our service terms.')
@section('keywords', 'terms of service, terms and conditions, user agreement, blogly terms, service terms')

@section('og_title', 'Terms of Service - Blogly')
@section('og_description', 'Read Blogly\'s Terms of Service to understand the rules and guidelines for using our blogging platform.')
@section('og_type', 'website')

@section('twitter_title', 'Terms of Service - Blogly')
@section('twitter_description', 'Read Blogly\'s Terms of Service to understand the rules and guidelines for using our blogging platform.')

@section('content')
<div class="container-fluid" style="background: linear-gradient(135deg, #000000 0%, #764ba2 100%); min-height: 100vh; padding: 2rem 0; margin-bottom: 0;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-lg" style="border: none; border-radius: 20px; overflow: hidden;">
                    <div class="card-header" style="background: linear-gradient(135deg, #000000 0%, #764ba2 100%); border: none;">
                        <h1 class="h3 mb-0 text-white text-center">
                            <i class="fas fa-file-contract me-2"></i>Terms of Service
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
                                <i class="fas fa-handshake me-2" style="color: #000000;"></i>Agreement to Terms
                            </h2>
                            <p style="color: #444; line-height: 1.8;">
                                By accessing and using Blogly, you accept and agree to be bound by the terms and provision of this agreement. If you do not agree to abide by the above, please do not use this service.
                            </p>
                        </div>

                        <div class="mb-4">
                            <h2 class="h4 mb-3" style="color: #333; font-weight: 600;">
                                <i class="fas fa-user-check me-2" style="color: #000000;"></i>User Accounts
                            </h2>
                            <p style="color: #444; line-height: 1.8;">
                                To access certain features of Blogly, you must register for an account. You agree to:
                            </p>
                            <ul style="color: #444; line-height: 1.8;">
                                <li>Provide accurate and complete information</li>
                                <li>Maintain the security of your password</li>
                                <li>Accept responsibility for all activities under your account</li>
                                <li>Notify us immediately of any unauthorized use</li>
                                <li>Be at least 13 years old to create an account</li>
                            </ul>
                        </div>

                        <div class="mb-4">
                            <h2 class="h4 mb-3" style="color: #333; font-weight: 600;">
                                <i class="fas fa-edit me-2" style="color: #000000;"></i>Content Guidelines
                            </h2>
                            <p style="color: #444; line-height: 1.8;">
                                When creating content on Blogly, you agree to:
                            </p>
                            <ul style="color: #444; line-height: 1.8;">
                                <li>Create original content or have proper permissions</li>
                                <li>Respect intellectual property rights</li>
                                <li>Not post harmful, offensive, or illegal content</li>
                                <li>Not spam or engage in fraudulent activities</li>
                                <li>Respect other users and maintain a positive community</li>
                            </ul>
                        </div>

                        <div class="mb-4">
                            <h2 class="h4 mb-3" style="color: #333; font-weight: 600;">
                                <i class="fas fa-ban me-2" style="color: #000000;"></i>Prohibited Uses
                            </h2>
                            <p style="color: #444; line-height: 1.8;">
                                You may not use Blogly:
                            </p>
                            <ul style="color: #444; line-height: 1.8;">
                                <li>For any unlawful purpose or to solicit others to perform unlawful acts</li>
                                <li>To violate any international, federal, provincial, or state regulations, rules, laws, or local ordinances</li>
                                <li>To infringe upon or violate our intellectual property rights or the intellectual property rights of others</li>
                                <li>To harass, abuse, insult, harm, defame, slander, disparage, intimidate, or discriminate</li>
                                <li>To submit false or misleading information</li>
                                <li>To upload or transmit viruses or any other type of malicious code</li>
                            </ul>
                        </div>

                        <div class="mb-4">
                            <h2 class="h4 mb-3" style="color: #333; font-weight: 600;">
                                <i class="fas fa-copyright me-2" style="color: #000000;"></i>Intellectual Property
                            </h2>
                            <p style="color: #444; line-height: 1.8;">
                                The service and its original content, features, and functionality are and will remain the exclusive property of Blogly and its licensors. The service is protected by copyright, trademark, and other laws. You retain ownership of the content you create, but grant us a license to display and distribute it through our platform.
                            </p>
                        </div>

                        <div class="mb-4">
                            <h2 class="h4 mb-3" style="color: #333; font-weight: 600;">
                                <i class="fas fa-exclamation-triangle me-2" style="color: #000000;"></i>Disclaimer
                            </h2>
                            <p style="color: #444; line-height: 1.8;">
                                The information on this website is provided on an "as is" basis. To the fullest extent permitted by law, Blogly excludes all representations, warranties, conditions and terms relating to our website and the use of this website.
                            </p>
                        </div>

                        <div class="mb-4">
                            <h2 class="h4 mb-3" style="color: #333; font-weight: 600;">
                                <i class="fas fa-gavel me-2" style="color: #000000;"></i>Limitation of Liability
                            </h2>
                            <p style="color: #444; line-height: 1.8;">
                                In no event shall Blogly, nor its directors, employees, partners, agents, suppliers, or affiliates, be liable for any indirect, incidental, special, consequential, or punitive damages, including without limitation, loss of profits, data, use, goodwill, or other intangible losses.
                            </p>
                        </div>

                        <div class="mb-4">
                            <h2 class="h4 mb-3" style="color: #333; font-weight: 600;">
                                <i class="fas fa-sync-alt me-2" style="color: #000000;"></i>Changes to Terms
                            </h2>
                            <p style="color: #444; line-height: 1.8;">
                                We reserve the right, at our sole discretion, to modify or replace these Terms at any time. If a revision is material, we will try to provide at least 30 days notice prior to any new terms taking effect.
                            </p>
                        </div>

                        <div class="mb-4">
                            <h2 class="h4 mb-3" style="color: #333; font-weight: 600;">
                                <i class="fas fa-envelope me-2" style="color: #000000;"></i>Contact Information
                            </h2>
                            <p style="color: #444; line-height: 1.8;">
                                If you have any questions about these Terms of Service, please contact us:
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
