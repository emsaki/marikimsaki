@extends('layouts.app')

@section('title', 'Contact')

@section('content')
<section class="page-hero section">
    <div class="section-inner">
        <p class="eyebrow">Contact</p>
        <h1>Let's build something reliable.</h1>
        <p>Send a project enquiry, collaboration request, or technical question. I’ll reply with the best next step.</p>
    </div>
</section>

<section class="section">
    <div class="section-inner contact-grid">
        <div class="content-panel">
            <h2>Contact Details</h2>
            <div class="contact-methods">
                <p><span>Response focus</span> Laravel systems, dashboards, integrations, and data workflows</p>
                <p><span>Best first message</span> Share the problem, users, timeline, and current stack</p>
                <p><span>Availability</span> Open to project enquiries and technical collaboration</p>
            </div>
        </div>

        <form class="contact-form" method="post" action="{{ route('contact.store') }}" novalidate>
            @csrf

            @if (session('status'))
                <p class="form-status">{{ session('status') }}</p>
            @endif

            @if ($errors->any())
                <div class="form-errors" role="alert">
                    <p>Please check the highlighted fields and try again.</p>
                </div>
            @endif

            <label>
                Name
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Your name" autocomplete="name" required maxlength="120">
                @error('name') <span>{{ $message }}</span> @enderror
            </label>

            <label>
                Email
                <input type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" autocomplete="email" required maxlength="180">
                @error('email') <span>{{ $message }}</span> @enderror
            </label>

            <label>
                Subject
                <input type="text" name="subject" value="{{ old('subject') }}" placeholder="Project enquiry" maxlength="160">
                @error('subject') <span>{{ $message }}</span> @enderror
            </label>

            <label>
                Message
                <textarea name="message" rows="5" placeholder="Tell me about the project" required maxlength="3000">{{ old('message') }}</textarea>
                @error('message') <span>{{ $message }}</span> @enderror
            </label>

            <label class="bot-field" aria-hidden="true">
                Website
                <input type="text" name="website" tabindex="-1" autocomplete="off">
            </label>

            <button type="submit">Send Message</button>
            <p class="form-note">Your message is protected with validation and spam checks.</p>
        </form>
    </div>
</section>
@endsection
