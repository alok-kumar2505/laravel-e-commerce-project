@extends('layouts.storefront', ['title' => 'EchoMart | Contact Us'])

@section('content')
    <div class="page-header" style="text-align: center; padding: 60px 20px; background: linear-gradient(135deg, var(--bg) 0%, rgba(200, 93, 46, 0.05) 100%); border-bottom: 1px solid var(--line);">
        <span class="eyebrow" style="margin-bottom: 12px; display: inline-block;">Get In Touch</span>
        <h1 style="font-size: clamp(2rem, 4vw, 3rem); margin: 0 0 16px;">We're here to help.</h1>
        <p class="lead" style="max-width: 600px; margin: 0 auto;">Have a question about an order, a product, or just want to say hi? Send us a message and our team will get back to you shortly.</p>
    </div>

    <section style="max-width: 1100px; margin: 40px auto; padding: 0 20px; display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 40px;">
        
        <!-- Contact Information Cards -->
        <div style="display: flex; flex-direction: column; gap: 20px;">

            {{-- Email --}}
            <div class="panel" style="background: var(--surface-strong); border: 1px solid var(--line); border-radius: 16px; padding: 30px; text-align: center; display: flex; flex-direction: column; align-items: center; gap: 16px;">
                <div style="width: 50px; height: 50px; border-radius: 50%; background: rgba(37,99,235,0.10); color: var(--accent); display: grid; place-items: center;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                </div>
                <h3 style="margin: 0;">Email Us</h3>
                <p style="color: var(--muted); margin: 0; line-height: 1.5;">Our team replies within 24 hours.</p>
                <a href="mailto:jyotistores25@gmail.com" style="color: var(--accent); font-weight: 700;">jyotistores25@gmail.com</a>
            </div>

            {{-- Phone --}}
            <div class="panel" style="background: var(--surface-strong); border: 1px solid var(--line); border-radius: 16px; padding: 30px; text-align: center; display: flex; flex-direction: column; align-items: center; gap: 16px;">
                <div style="width: 50px; height: 50px; border-radius: 50%; background: rgba(37,99,235,0.10); color: var(--accent); display: grid; place-items: center;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 11.9a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.6 1h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.62a16 16 0 0 0 6 6l.96-.96a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                </div>
                <h3 style="margin: 0;">Call Us</h3>
                <p style="color: var(--muted); margin: 0; line-height: 1.5;">Mon – Sat, 9 AM to 7 PM IST</p>
                <a href="tel:6205976115" style="color: var(--accent); font-weight: 700; font-size: 1.1rem;">+91 6205976115</a>
            </div>

            {{-- Address --}}
            <div class="panel" style="background: var(--surface-strong); border: 1px solid var(--line); border-radius: 16px; padding: 30px; text-align: center; display: flex; flex-direction: column; align-items: center; gap: 16px;">
                <div style="width: 50px; height: 50px; border-radius: 50%; background: rgba(37,99,235,0.10); color: var(--accent); display: grid; place-items: center;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                </div>
                <h3 style="margin: 0;">Visit Us</h3>
                <p style="color: var(--muted); margin: 0; line-height: 1.7; font-size: 0.92rem;">
                    Dharmsamaj Chowk,<br>
                    Motihari, East Champaran,<br>
                    Bihar – 845401, India
                </p>
            </div>

        </div>

        <!-- Contact Form -->
        <div class="panel" style="background: var(--surface-strong); border: 1px solid var(--line); border-radius: 16px; padding: 40px; box-shadow: var(--shadow-md);">
            <h2 style="margin-bottom: 24px;">Send a message</h2>
            
            @if ($errors->any())
                <div style="background: rgba(239, 68, 68, 0.1); color: #ef4444; padding: 16px; border-radius: 8px; margin-bottom: 24px; border: 1px solid rgba(239, 68, 68, 0.2);">
                    <ul style="margin: 0; padding-left: 20px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('contact.send') }}" class="stack">
                @csrf
                <div class="field" style="margin-bottom: 20px;">
                    <label for="name" style="display: block; margin-bottom: 8px; font-weight: 500;">Your Name</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" placeholder="John Doe" required style="width: 100%; padding: 12px 16px; border-radius: 8px; border: 1px solid var(--line); background: var(--bg); color: var(--text);">
                </div>

                <div class="field" style="margin-bottom: 20px;">
                    <label for="email" style="display: block; margin-bottom: 8px; font-weight: 500;">Email Address</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="john@example.com" required style="width: 100%; padding: 12px 16px; border-radius: 8px; border: 1px solid var(--line); background: var(--bg); color: var(--text);">
                </div>

                <div class="field" style="margin-bottom: 24px;">
                    <label for="message" style="display: block; margin-bottom: 8px; font-weight: 500;">Message</label>
                    <textarea id="message" name="message" rows="5" placeholder="How can we help you?" required style="width: 100%; padding: 12px 16px; border-radius: 8px; border: 1px solid var(--line); background: var(--bg); color: var(--text); resize: vertical;">{{ old('message') }}</textarea>
                </div>

                <button class="cta" type="submit" style="width: 100%; padding: 14px; font-size: 1.1rem;">Send Message</button>
            </form>
        </div>
    </section>
@endsection