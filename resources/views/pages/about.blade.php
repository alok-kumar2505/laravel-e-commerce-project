@extends('layouts.storefront', ['title' => 'EchoMart | About Us'])

@section('content')
    <div class="page-header" style="text-align: center; padding: 60px 20px; background: linear-gradient(135deg, var(--bg) 0%, rgba(200, 93, 46, 0.05) 100%); border-bottom: 1px solid var(--line);">
        <span class="eyebrow" style="margin-bottom: 12px; display: inline-block;">Our Story</span>
        <h1 style="font-size: clamp(2rem, 4vw, 3rem); margin: 0 0 16px;">Built for a simple store that can grow with you.</h1>
        <p class="lead" style="max-width: 600px; margin: 0 auto;">EchoMart is a clean, dynamic ecommerce platform designed to provide a premium shopping experience without the bloated complexity.</p>
    </div>

    <section class="panel" style="max-width: 1000px; margin: 40px auto; padding: 0 20px;">
        <div class="hero" style="margin-top: 0; padding: 0; grid-template-columns: 1fr 1fr; background: transparent; box-shadow: none; backdrop-filter: none; gap: 40px; align-items: center;">
            <div style="flex: 1;">
                <img src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?auto=format&fit=crop&w=800&q=80" alt="Our Team" style="width: 100%; border-radius: 20px; box-shadow: var(--shadow-md);">
            </div>
            
            <div style="flex: 1;">
                <h2 style="font-size: 2rem; margin-bottom: 20px;">What we focus on</h2>
                <p style="color: var(--muted); line-height: 1.6; margin-bottom: 20px;">We believe that online shopping should be fast, seamless, and visually stunning. That's why we focused on building a platform that puts the user experience first.</p>
                
                <ul class="feature-list" style="margin-top: 18px; display: flex; flex-direction: column; gap: 16px;">
                    <li style="display: flex; align-items: flex-start; gap: 12px;">
                        <span style="color: var(--accent); font-size: 1.2rem;">✓</span>
                        <span><strong>Simple storefront flow</strong> with clear navigation and product discovery.</span>
                    </li>
                    <li style="display: flex; align-items: flex-start; gap: 12px;">
                        <span style="color: var(--accent); font-size: 1.2rem;">✓</span>
                        <span><strong>Fast product browsing</strong> and session-backed cart actions.</span>
                    </li>
                    <li style="display: flex; align-items: flex-start; gap: 12px;">
                        <span style="color: var(--accent); font-size: 1.2rem;">✓</span>
                        <span><strong>Database-backed</strong> user login, signup, and profile management.</span>
                    </li>
                    <li style="display: flex; align-items: flex-start; gap: 12px;">
                        <span style="color: var(--accent); font-size: 1.2rem;">✓</span>
                        <span><strong>Responsive pages</strong> that work beautifully on both desktop and mobile.</span>
                    </li>
                </ul>
            </div>
        </div>
    </section>

    <section class="panel" style="max-width: 1000px; margin: 0 auto 60px; padding: 40px; background: var(--surface-strong); border-radius: 20px; border: 1px solid var(--line); text-align: center;">
        <h2 style="margin-bottom: 16px;">Ready to start shopping?</h2>
        <p style="color: var(--muted); margin-bottom: 24px;">Browse our latest collections and find exactly what you're looking for.</p>
        <a class="cta" href="{{ route('collections.index') }}" style="display: inline-block;">View All Products</a>
    </section>
@endsection