@extends('layouts.app')

@section('title', 'Contact Us - Blogly')
@section('description', 'Get in touch with the Blogly team. Contact Sai Praveen for support, feedback, or any questions about our blogging platform.')
@section('keywords', 'contact us, support, help, blogly contact, get in touch, customer service')

@section('og_title', 'Contact Us - Blogly')
@section('og_description', 'Get in touch with the Blogly team. Contact Sai Praveen for support, feedback, or any questions about our blogging platform.')
@section('og_type', 'website')

@section('twitter_title', 'Contact Us - Blogly')
@section('twitter_description', 'Get in touch with the Blogly team. Contact Sai Praveen for support, feedback, or any questions about our blogging platform.')

@section('content')
<div class="container-fluid" style="background: linear-gradient(135deg, #000000 0%, #764ba2 100%); min-height: 100vh; padding: 2rem 0; margin-bottom: 0;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-lg" style="border: none; border-radius: 20px; overflow: hidden;">
                    <div class="card-header" style="background: linear-gradient(135deg, #000000 0%, #764ba2 100%); border: none;">
                        <h1 class="h3 mb-0 text-white text-center">
                            <i class="fas fa-envelope me-2"></i>Contact Us
                        </h1>
                    </div>
                    <div class="card-body" style="background: white; padding: 2.5rem;">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <h2 class="h4 mb-3" style="color: #333; font-weight: 600;">
                                        <i class="fas fa-user me-2" style="color: #000000;"></i>About the Developer
                                    </h2>
                                    <div class="contact-info" style="background: #f8f9fa; padding: 1.5rem; border-radius: 15px; border-left: 4px solid #000000;">
                                        <div class="d-flex align-items-center mb-3">
                                            <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center me-3" style="width: 60px; height: 60px;">
                                                <i class="fas fa-user text-white" style="font-size: 24px;"></i>
                                            </div>
                                            <div>
                                                <h5 class="mb-1" style="color: #333; font-weight: 600;">Sai Praveen</h5>
                                                <p class="mb-0 text-muted">Web Developer & Creator of Blogly</p>
                                            </div>
                                        </div>
                                        <p style="color: #444; line-height: 1.6;">
                                            Hi! I'm Sai Praveen, a passionate web developer with 4+ years of experience in PHP, Laravel, and modern web technologies. I created Blogly to provide a platform where writers and readers can connect, share stories, and inspire each other.
                                        </p>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <h2 class="h4 mb-3" style="color: #333; font-weight: 600;">
                                        <i class="fas fa-phone me-2" style="color: #000000;"></i>Get in Touch
                                    </h2>
                                    <div class="contact-methods">
                                        <div class="contact-item mb-3 p-3" style="background: #f8f9fa; border-radius: 15px; border-left: 4px solid #000000;">
                                            <div class="d-flex align-items-center">
                                                <div class="contact-icon me-3">
                                                    <i class="fas fa-envelope" style="color: #000000; font-size: 1.2rem;"></i>
                                                </div>
                                                <div>
                                                    <h6 class="mb-1" style="color: #333; font-weight: 600;">Email</h6>
                                                    <a href="mailto:chsai.p13@gmail.com" style="color: #000000; text-decoration: none;">chsai.p13@gmail.com</a>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="contact-item mb-3 p-3" style="background: #f8f9fa; border-radius: 15px; border-left: 4px solid #000000;">
                                            <div class="d-flex align-items-center">
                                                <div class="contact-icon me-3">
                                                    <i class="fas fa-phone" style="color: #000000; font-size: 1.2rem;"></i>
                                                </div>
                                                <div>
                                                    <h6 class="mb-1" style="color: #333; font-weight: 600;">Mobile</h6>
                                                    <a href="tel:+918106355694" style="color: #000000; text-decoration: none;">+91 8106355694</a>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="contact-item mb-3 p-3" style="background: #f8f9fa; border-radius: 15px; border-left: 4px solid #000000;">
                                            <div class="d-flex align-items-center">
                                                <div class="contact-icon me-3">
                                                    <i class="fab fa-github" style="color: #000000; font-size: 1.2rem;"></i>
                                                </div>
                                                <div>
                                                    <h6 class="mb-1" style="color: #333; font-weight: 600;">GitHub</h6>
                                                    <a href="https://github.com/SaiP13" target="_blank" style="color: #000000; text-decoration: none;">github.com/SaiP13</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-4">
                                    <h2 class="h4 mb-3" style="color: #333; font-weight: 600;">
                                        <i class="fas fa-comment-dots me-2" style="color: #000000;"></i>Send a Message
                                    </h2>
                                    <form>
                                        <div class="mb-3">
                                            <label class="form-label" style="color: #333; font-weight: 600;">
                                                <i class="fas fa-user me-1" style="color: #000000;"></i>Your Name
                                            </label>
                                            <input type="text" class="form-control" style="border-radius: 15px; border: 2px solid #e9ecef; padding: 1rem;" placeholder="Enter your name...">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label" style="color: #333; font-weight: 600;">
                                                <i class="fas fa-envelope me-1" style="color: #000000;"></i>Your Email
                                            </label>
                                            <input type="email" class="form-control" style="border-radius: 15px; border: 2px solid #e9ecef; padding: 1rem;" placeholder="Enter your email...">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label" style="color: #333; font-weight: 600;">
                                                <i class="fas fa-tag me-1" style="color: #000000;"></i>Subject
                                            </label>
                                            <input type="text" class="form-control" style="border-radius: 15px; border: 2px solid #e9ecef; padding: 1rem;" placeholder="What's this about?">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label" style="color: #333; font-weight: 600;">
                                                <i class="fas fa-edit me-1" style="color: #000000;"></i>Message
                                            </label>
                                            <textarea class="form-control" rows="5" style="border-radius: 15px; border: 2px solid #e9ecef; padding: 1rem; resize: vertical;" placeholder="Tell us how we can help..."></textarea>
                                        </div>
                                        <button type="submit" class="btn w-100" style="background: linear-gradient(135deg, #000000 0%, #764ba2 100%); color: white; border: none; border-radius: 25px; padding: 12px; font-weight: 600;">
                                            <i class="fas fa-paper-plane me-2"></i>Send Message
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <h2 class="h4 mb-3" style="color: #333; font-weight: 600;">
                                <i class="fas fa-question-circle me-2" style="color: #000000;"></i>Frequently Asked Questions
                            </h2>
                            <div class="accordion" id="faqAccordion">
                                <div class="accordion-item" style="border: none; border-radius: 15px; margin-bottom: 1rem; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq1" style="border-radius: 15px;">
                                            How do I create a blog post?
                                        </button>
                                    </h2>
                                    <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            Simply log in to your account and click the "Add Blog" button in your profile dropdown. Fill in the title, content, and optionally add an image to create your post.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item" style="border: none; border-radius: 15px; margin-bottom: 1rem; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2" style="border-radius: 15px;">
                                            Can I edit my profile information?
                                        </button>
                                    </h2>
                                    <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            Yes! Click on your profile dropdown and select "My Profile" to update your name, email, mobile number, and profile picture.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item" style="border: none; border-radius: 15px; margin-bottom: 1rem; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3" style="border-radius: 15px;">
                                            How do I contact support?
                                        </button>
                                    </h2>
                                    <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            You can reach out to us via email at chsai.p13@gmail.com or call us at +91 8106355694. We typically respond within 24 hours.
                                        </div>
                                    </div>
                                </div>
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
