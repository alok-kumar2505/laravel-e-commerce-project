<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ $title ?? config('app.name', 'Laravel') }}</title>
        <style>
            :root {
                color-scheme: light;
                --bg: #f0f4ff;
                --surface: rgba(255, 255, 255, 0.92);
                --surface-strong: #ffffff;
                --text: #0f172a;
                --fg: #0f172a;
                --muted: #64748b;
                --accent: #2563eb;
                --accent-2: #1d4ed8;
                --accent-glow: rgba(37, 99, 235, 0.22);
                --line: rgba(15, 23, 42, 0.1);
                --shadow: 0 20px 60px rgba(37, 99, 235, 0.12);
                --bg-gradient-start: #eef2ff;
                --bg-gradient-end: #f0f4ff;
            }

            html.dark {
                color-scheme: dark;
                --bg: #080d1a;
                --surface: rgba(15, 23, 50, 0.88);
                --surface-strong: #0f172a;
                --text: #f1f5f9;
                --fg: #f1f5f9;
                --muted: #94a3b8;
                --accent: #60a5fa;
                --accent-2: #93c5fd;
                --accent-glow: rgba(96, 165, 250, 0.22);
                --line: rgba(241, 245, 249, 0.1);
                --shadow: 0 20px 60px rgba(0, 0, 0, 0.7);
                --bg-gradient-start: #0a1020;
                --bg-gradient-end: #080d1a;
            }

            * {
                box-sizing: border-box;
            }

            html {
                scroll-behavior: smooth;
                transition: background-color 0.4s ease, color 0.4s ease;
            }

            body {
                margin: 0;
                min-height: 100vh;
                font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
                color: var(--text);
                background:
                    radial-gradient(circle at 15% 10%, rgba(37, 99, 235, 0.10), transparent 35%),
                    radial-gradient(circle at 85% 5%, rgba(99, 102, 241, 0.08), transparent 30%),
                    linear-gradient(180deg, var(--bg-gradient-start) 0%, var(--bg-gradient-end) 100%);
                transition: background 0.4s ease, color 0.4s ease;
            }

            a {
                color: inherit;
                text-decoration: none;
                transition: color 0.2s ease, transform 0.2s ease;
            }

            button,
            input,
            select,
            textarea {
                font: inherit;
            }

            .page {
                width: 100%;
                margin: 0;
                padding: 24px 24px 48px;
            }

            .topbar,
            .panel,
            .footer {
                backdrop-filter: blur(24px);
                background: var(--surface);
                border: 1px solid var(--line);
                box-shadow: var(--shadow);
                transition: background 0.4s ease, border-color 0.4s ease, box-shadow 0.4s ease;
            }

            .topbar {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 18px;
                padding: 18px 22px;
                border-radius: 24px;
                position: sticky;
                top: 18px;
                z-index: 10;
            }

            .brand {
                display: flex;
                align-items: center;
                gap: 12px;
                font-weight: 800;
                letter-spacing: 0.02em;
            }

            .brand-mark {
                width: 42px;
                height: 42px;
                border-radius: 14px;
                display: grid;
                place-items: center;
                color: white;
                background: linear-gradient(135deg, #2563eb, #6366f1);
                box-shadow: 0 8px 24px rgba(37, 99, 235, 0.35);
            }

            .nav {
                display: flex;
                gap: 18px;
                color: var(--muted);
                font-size: 0.96rem;
                flex-wrap: wrap;
                justify-content: center;
            }

            .nav a {
                font-weight: 700;
                transition: color 0.2s ease, transform 0.2s ease;
            }
            .nav a:hover {
                color: var(--text);
                transform: translateY(-1px);
            }

            .nav-center {
                flex: 1;
                justify-content: center;
            }

            .nav-actions {
                justify-content: flex-end;
                margin-left: auto;
            }

            .cart-button {
                display: inline-flex;
                align-items: center;
                gap: 10px;
                padding: 11px 16px;
                border-radius: 999px;
                background: var(--surface-strong);
                border: 1px solid var(--line);
                color: var(--text);
                box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.1);
                transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.4s ease;
            }
            .cart-button:hover {
                transform: translateY(-2px);
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            }

            .cart-button strong {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                min-width: 28px;
                height: 28px;
                padding: 0 8px;
                border-radius: 999px;
                background: linear-gradient(135deg, #2563eb, #6366f1);
                color: #fff;
                font-size: 0.88rem;
            }

            .cta,
            .ghost,
            .theme-toggle {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 10px;
                padding: 13px 20px;
                border-radius: 999px;
                font-weight: 700;
                transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.4s ease;
                cursor: pointer;
                border: none;
            }

            .cta {
                background: linear-gradient(135deg, #2563eb, #6366f1);
                color: #fff;
                box-shadow: 0 10px 28px rgba(37, 99, 235, 0.30);
            }
            .cta:hover {
                transform: translateY(-2px);
                box-shadow: 0 16px 36px rgba(37, 99, 235, 0.42);
            }

            .ghost,
            .theme-toggle {
                background: var(--surface-strong);
                border: 1px solid var(--line);
                color: var(--text);
            }
            .ghost:hover,
            .theme-toggle:hover {
                transform: translateY(-2px);
                border-color: var(--accent);
                box-shadow: 0 4px 18px rgba(37, 99, 235, 0.12);
            }
            
            .theme-toggle {
                padding: 11px;
                border-radius: 50%;
                width: 44px;
                height: 44px;
            }

            .panel {
                border-radius: 30px;
                padding: 28px;
                margin-top: 22px;
            }

            .hero {
                margin-top: 22px;
                border-radius: 34px;
                padding: 36px;
                display: grid;
                grid-template-columns: 1.2fr 0.8fr;
                gap: 28px;
                overflow: hidden;
                position: relative;
            }

            .hero::after {
                content: "";
                position: absolute;
                inset: auto -120px -120px auto;
                width: 280px;
                height: 280px;
                border-radius: 50%;
                background: radial-gradient(circle, rgba(37, 99, 235, 0.18), transparent 72%);
                pointer-events: none;
            }

            .eyebrow,
            .chip,
            .label {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                padding: 8px 14px;
                border-radius: 999px;
                background: rgba(37, 99, 235, 0.10);
                color: var(--accent);
                font-weight: 700;
                font-size: 0.9rem;
            }

            .eyebrow {
                width: fit-content;
            }

            h1,
            h2,
            h3 {
                margin: 0;
                letter-spacing: -0.03em;
            }

            h1 {
                margin: 18px 0 16px;
                font-size: clamp(2.8rem, 5vw, 5.2rem);
                line-height: 0.98;
                letter-spacing: -0.05em;
            }

            h2 {
                font-size: clamp(1.5rem, 3vw, 2.3rem);
            }

            .lead,
            .muted,
            .copy {
                color: var(--muted);
                line-height: 1.75;
            }

            .hero-actions,
            .actions {
                display: flex;
                flex-wrap: wrap;
                gap: 14px;
                margin-top: 28px;
            }

            .stats {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 14px;
                margin-top: 30px;
            }

            .stat,
            .card,
            .product-card,
            .category-card,
            .notice {
                background: var(--surface-strong);
                border: 1px solid var(--line);
                border-radius: 24px;
                transition: background 0.4s ease, border-color 0.4s ease, transform 0.3s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            }

            .product-card:hover,
            .category-card:hover {
                transform: translateY(-6px);
                box-shadow: 0 16px 48px rgba(37, 99, 235, 0.14);
                border-color: rgba(37, 99, 235, 0.35);
            }

            .stat {
                padding: 18px;
            }

            .stat strong {
                display: block;
                font-size: 1.45rem;
                margin-bottom: 6px;
            }

            .showcase {
                display: grid;
                gap: 16px;
                align-content: start;
            }

            .promo-card {
                border-radius: 28px;
                padding: 24px;
                background: linear-gradient(160deg, #1e3a8a 0%, #1e1b4b 100%);
                color: #fff;
                min-height: 260px;
                display: flex;
                flex-direction: column;
                justify-content: space-between;
                position: relative;
                overflow: hidden;
            }

            .promo-card::before {
                content: "";
                position: absolute;
                inset: auto -30px -30px auto;
                width: 170px;
                height: 170px;
                border-radius: 50%;
                background: rgba(255, 255, 255, 0.08);
            }

            .price-badge {
                display: inline-flex;
                width: fit-content;
                padding: 8px 12px;
                border-radius: 999px;
                background: rgba(255, 255, 255, 0.12);
                border: 1px solid rgba(255, 255, 255, 0.14);
                font-weight: 700;
            }

            .grid {
                display: grid;
                gap: 16px;
            }

            .grid.categories,
            .grid.products {
                grid-template-columns: repeat(4, minmax(0, 1fr));
            }

            .demo-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .category-card,
            .product-card {
                padding: 18px;
            }

            .category-card {
                min-height: 150px;
                display: flex;
                flex-direction: column;
                justify-content: space-between;
            }

            .category-card h3,
            .product-card h3 {
                margin: 10px 0 6px;
                font-size: 1.05rem;
            }

            .product-image {
                height: 164px;
                border-radius: 18px;
                margin-bottom: 14px;
                background: linear-gradient(135deg, rgba(37, 99, 235, 0.15), rgba(99, 102, 241, 0.08));
                position: relative;
                overflow: hidden;
            }

            .product-image::before,
            .product-image::after {
                content: "";
                position: absolute;
                border-radius: 50%;
            }

            .product-image::before {
                width: 110px;
                height: 110px;
                right: -18px;
                top: -8px;
                background: rgba(255, 255, 255, 0.25);
            }

            .product-image::after {
                width: 72px;
                height: 72px;
                left: 18px;
                bottom: 16px;
                background: rgba(99, 102, 241, 0.15);
            }

            .product-meta {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
                margin-top: 14px;
            }

            .product-meta strong {
                font-size: 1.08rem;
            }

            .feature-list {
                list-style: none;
                display: grid;
                gap: 12px;
                margin: 0;
                padding: 0;
            }

            .feature-list li,
            .notice {
                padding: 14px 16px;
            }

            .footer {
                margin-top: 22px;
                border-radius: 28px;
                padding: 20px 24px;
                display: grid;
                grid-template-columns: 1.2fr 0.9fr 0.9fr;
                gap: 16px;
                color: var(--muted);
            }

            .footer-block {
                display: grid;
                gap: 8px;
            }

            .footer-link {
                color: var(--text);
                font-weight: 700;
            }

            .auth-shell,
            .cart-shell {
                display: grid;
                grid-template-columns: minmax(0, 0.88fr) minmax(320px, 0.72fr);
                gap: 22px;
            }

            .form-card,
            .summary-card {
                padding: 26px;
            }

            .field-grid {
                display: grid;
                gap: 14px;
            }

            .field label {
                display: block;
                margin-bottom: 7px;
                font-weight: 700;
            }

            .field input,
            .field select,
            .field textarea {
                width: 100%;
                border-radius: 16px;
                border: 1px solid var(--line);
                background: var(--bg);
                color: var(--text);
                padding: 14px 15px;
                outline: none;
                transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.4s ease;
            }

            .field input:focus,
            .field select:focus,
            .field textarea:focus {
                border-color: rgba(37, 99, 235, 0.5);
                box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
            }

            .error-list {
                margin: 0 0 16px;
                padding: 14px 16px;
                border-radius: 18px;
                background: rgba(229, 57, 53, 0.1);
                border: 1px solid rgba(229, 57, 53, 0.18);
                color: #9e2b27;
            }

            .status {
                margin: 18px 0 0;
                padding: 14px 16px;
                border-radius: 18px;
                background: rgba(37, 99, 235, 0.09);
                border: 1px solid rgba(37, 99, 235, 0.2);
                color: var(--accent);
                font-weight: 600;
            }

            .table-list {
                display: grid;
                gap: 12px;
            }

            .cart-item {
                display: grid;
                grid-template-columns: 1fr auto;
                gap: 16px;
                align-items: center;
            }

            .cart-item__meta {
                display: flex;
                flex-wrap: wrap;
                gap: 10px;
                color: var(--muted);
                margin-top: 8px;
            }

            .quantity-form {
                display: flex;
                gap: 10px;
                align-items: center;
                flex-wrap: wrap;
            }

            .quantity-form input {
                width: 90px;
                text-align: center;
            }

            .summary-line {
                display: flex;
                justify-content: space-between;
                gap: 12px;
                margin: 12px 0;
                color: var(--muted);
            }

            .summary-line strong {
                color: var(--text);
            }

            .subtotal {
                font-size: 1.4rem;
                font-weight: 800;
                color: var(--text);
            }

            .stack {
                display: grid;
                gap: 14px;
            }

            @media (max-width: 980px) {
                .hero,
                .auth-shell,
                .cart-shell {
                    grid-template-columns: 1fr;
                }

                .grid.categories,
                .grid.products {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                }
            }

            @media (max-width: 720px) {
                .page {
                    padding: 10px 12px 32px;
                }

                .topbar,
                .footer,
                .panel,
                .hero {
                    padding: 20px;
                    border-radius: 22px;
                }

                .footer {
                    grid-template-columns: 1fr;
                }

                .nav {
                    justify-content: flex-start;
                }

                .grid.categories,
                .grid.products,
                .stats,
                .demo-grid {
                    grid-template-columns: 1fr;
                }

                h1 {
                    font-size: clamp(2.3rem, 12vw, 3.5rem);
                }

                .cart-item {
                    grid-template-columns: 1fr;
                }
            }

            /* ── Dark mode explicit overrides ── */
            html.dark .field input,
            html.dark .field select,
            html.dark .field textarea {
                background: #1e293b;
                color: #f1f5f9;
                border-color: rgba(241, 245, 249, 0.12);
            }
            html.dark .field input::placeholder,
            html.dark .field textarea::placeholder {
                color: #64748b;
            }
            html.dark .stat strong,
            html.dark h1, html.dark h2, html.dark h3,
            html.dark .summary-line strong,
            html.dark .subtotal {
                color: #f1f5f9;
            }
            html.dark .ghost {
                background: #1e293b;
                border-color: rgba(241, 245, 249, 0.12);
                color: #f1f5f9;
            }
            html.dark .cart-button {
                background: #1e293b;
                border-color: rgba(241, 245, 249, 0.12);
                color: #f1f5f9;
            }
            html.dark .panel,
            html.dark .topbar {
                background: rgba(15, 23, 50, 0.92);
                border-color: rgba(241, 245, 249, 0.08);
            }
            html.dark .stat,
            html.dark .card,
            html.dark .product-card,
            html.dark .category-card,
            html.dark .notice {
                background: #0f172a;
                border-color: rgba(241, 245, 249, 0.08);
            }
            html.dark .notice {
                color: #94a3b8;
            }
            html.dark .status {
                background: rgba(96, 165, 250, 0.1);
                border-color: rgba(96, 165, 250, 0.25);
                color: #93c5fd;
            }
        </style>
    </head>
    <body>
        <div class="page">
            <header class="topbar">
                <a class="brand" href="/">
                    <div class="brand-mark">E</div>
                    <div>
                        <div>EchoMart</div>
                        <div style="color: var(--muted); font-size: 0.88rem; font-weight: 500;">Discover Amazing Products</div>
                    </div>
                </a>

                <nav class="nav nav-center" aria-label="Primary">
                    <a href="{{ route('collections.index') }}">All Collections</a>
                    <a href="{{ route('about') }}">About Us</a>
                    <a href="{{ route('contact') }}">Contact Us</a>
                    <a href="{{ route('faq') }}">FAQ</a>
                </nav>

                <nav class="nav nav-actions" aria-label="Account actions">
                    <button type="button" class="theme-toggle" id="theme-toggle" aria-label="Toggle dark mode">
                        <!-- Sun Icon for Light Mode (hidden in light mode by default script later) -->
                        <svg id="theme-toggle-light-icon" class="hidden" width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="5"></circle>
                            <line x1="12" y1="1" x2="12" y2="3"></line>
                            <line x1="12" y1="21" x2="12" y2="23"></line>
                            <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
                            <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
                            <line x1="1" y1="12" x2="3" y2="12"></line>
                            <line x1="21" y1="12" x2="23" y2="12"></line>
                            <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
                            <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
                        </svg>
                        <!-- Moon Icon for Dark Mode -->
                        <svg id="theme-toggle-dark-icon" class="hidden" width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
                        </svg>
                    </button>

                    <a class="cart-button" href="/cart" aria-label="Open cart">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M3 5H5.5L7.2 14.2C7.35 15.04 8.08 15.65 8.94 15.65H18.1C18.93 15.65 19.64 15.06 19.8 14.24L21 8H6.1" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            <circle cx="9.2" cy="19.2" r="1.4" fill="currentColor"/>
                            <circle cx="17.1" cy="19.2" r="1.4" fill="currentColor"/>
                        </svg>
                        <span>Cart</span>
                        <strong>{{ $cartCount ?? 0 }}</strong>
                    </a>

                    @auth
                        @if(Auth::user()->is_admin)
                            <a class="cta" href="{{ route('admin.dashboard') }}" style="padding: 11px 16px;">Admin Panel</a>
                        @endif
                        <a class="ghost" href="{{ route('orders.index') }}" style="padding: 11px 16px; display:inline-flex; align-items:center; gap:7px;">
                            <svg width="17" height="17" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2M9 5a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2M9 5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2m-6 9 2 2 4-4"/></svg>
                            My Orders
                        </a>
                        <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                            @csrf
                            <button type="submit" class="ghost">Logout</button>
                        </form>
                    @else
                        <a class="ghost" href="{{ route('login') }}">Login</a>
                        <a class="ghost" href="{{ route('register') }}">Signup</a>
                    @endauth
                </nav>
            </header>

            @if (session('status'))
                <div class="status">{{ session('status') }}</div>
            @endif

            @yield('content')

            <footer class="flipkart-footer" id="contact-us">
                <div class="footer-top">
                    <div class="footer-col">
                        <strong>ABOUT</strong>
                        <a href="#">Contact Us</a>
                        <a href="#">About Us</a>
                        <a href="#">Careers</a>
                        <a href="#">EchoMart Stories</a>
                        <a href="#">Press</a>
                        <a href="#">Corporate Information</a>
                    </div>
                    <div class="footer-col">
                        <strong>HELP</strong>
                        <a href="#">Payments</a>
                        <a href="#">Shipping</a>
                        <a href="#">Cancellation & Returns</a>
                        <a href="#">FAQ</a>
                        <a href="#">Report Infringement</a>
                    </div>
                    <div class="footer-col">
                        <strong>CONSUMER POLICY</strong>
                        <a href="#">Cancellation & Returns</a>
                        <a href="#">Terms Of Use</a>
                        <a href="#">Security</a>
                        <a href="#">Privacy</a>
                        <a href="#">Sitemap</a>
                        <a href="#">Grievance Redressal</a>
                    </div>
                    <div class="footer-col">
                        <strong>SOCIAL</strong>
                        <a href="#">Facebook</a>
                        <a href="#">Twitter</a>
                        <a href="#">YouTube</a>
                    </div>
                    <div class="footer-col border-left">
                        <strong>Mail Us:</strong>
                        <p>EchoMart (Jyoti Stores),<br>
                        Dharmsamaj Chowk,<br>
                        Motihari, East Champaran,<br>
                        Bihar – 845401, India</p>
                        <a href="mailto:jyotistores25@gmail.com" style="color:#fff;">jyotistores25@gmail.com</a>
                    </div>
                    <div class="footer-col">
                        <strong>Registered Office Address:</strong>
                        <p>EchoMart (Jyoti Stores),<br>
                        Dharmsamaj Chowk,<br>
                        Motihari, East Champaran,<br>
                        Bihar – 845401, India<br>
                        Telephone: <a href="tel:6205976115">6205976115</a></p>
                    </div>
                </div>
                <div class="footer-bottom">
                    <div class="footer-bottom-links">
                        <a href="#"><span class="icon">💼</span> Become a Seller</a>
                        <a href="#"><span class="icon">⭐</span> Advertise</a>
                        <a href="#"><span class="icon">🎁</span> Gift Cards</a>
                        <a href="#"><span class="icon">❓</span> Help Center</a>
                    </div>
                    <div class="copyright">
                        © 2007-2026 EchoMart.com
                    </div>
                    <div class="payment-methods">
                        <img src="https://static-assets-web.flixcart.com/batman-returns/batman-returns/p/images/payment-method-c454fb.svg" alt="Payment Methods">
                    </div>
                </div>
            </footer>
            <style>
                .flipkart-footer {
                    margin-top: 40px;
                    background: #172337;
                    color: #fff;
                    font-family: Inter, sans-serif;
                    border-radius: 0;
                    margin-left: -24px;
                    margin-right: -24px;
                    margin-bottom: -48px;
                }
                html.dark .flipkart-footer {
                    background: #0f172a;
                }
                .footer-top {
                    display: grid;
                    grid-template-columns: repeat(4, 1fr) 1.5fr 1.5fr;
                    gap: 20px;
                    padding: 40px 60px;
                    border-bottom: 1px solid #454d5e;
                }
                .footer-col {
                    display: flex;
                    flex-direction: column;
                    gap: 10px;
                }
                .footer-col.border-left {
                    border-left: 1px solid #454d5e;
                    padding-left: 20px;
                }
                .footer-col strong {
                    color: #878787;
                    font-size: 0.8rem;
                    font-weight: 400;
                    margin-bottom: 8px;
                }
                .footer-col a {
                    color: #fff;
                    font-size: 0.8rem;
                    text-decoration: none;
                }
                .footer-col a:hover {
                    text-decoration: underline;
                }
                .footer-col p {
                    color: #fff;
                    font-size: 0.8rem;
                    line-height: 1.5;
                    margin: 0;
                }
                .footer-bottom {
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    padding: 20px 60px;
                    flex-wrap: wrap;
                    gap: 20px;
                }
                .footer-bottom-links {
                    display: flex;
                    gap: 24px;
                }
                .footer-bottom-links a {
                    color: #fff;
                    font-size: 0.85rem;
                    display: flex;
                    align-items: center;
                    gap: 8px;
                    text-decoration: none;
                }
                .footer-bottom-links a:hover {
                    text-decoration: underline;
                }
                .copyright {
                    font-size: 0.85rem;
                }
                @media (max-width: 1024px) {
                    .footer-top {
                        grid-template-columns: repeat(2, 1fr);
                    }
                    .footer-col.border-left {
                        border-left: none;
                        padding-left: 0;
                    }
                }
                @media (max-width: 768px) {
                    .footer-top {
                        grid-template-columns: 1fr;
                        padding: 30px;
                    }
                    .footer-bottom {
                        padding: 20px 30px;
                        flex-direction: column;
                        text-align: center;
                    }
                    .footer-bottom-links {
                        flex-direction: column;
                        gap: 12px;
                    }
                }
            </style>
        </div>
        <style>
            .hidden { display: none; }
        </style>
        <script>
            // On page load or when changing themes, best to add inline in `head` to avoid FOUC, but appending here works
            if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
                document.getElementById('theme-toggle-light-icon').classList.remove('hidden');
            } else {
                document.documentElement.classList.remove('dark');
                document.getElementById('theme-toggle-dark-icon').classList.remove('hidden');
            }

            var themeToggleBtn = document.getElementById('theme-toggle');
            var themeToggleDarkIcon = document.getElementById('theme-toggle-dark-icon');
            var themeToggleLightIcon = document.getElementById('theme-toggle-light-icon');

            themeToggleBtn.addEventListener('click', function() {
                themeToggleDarkIcon.classList.toggle('hidden');
                themeToggleLightIcon.classList.toggle('hidden');

                if (localStorage.theme === 'light') {
                    document.documentElement.classList.add('dark');
                    localStorage.theme = 'dark';
                } else if (localStorage.theme === 'dark') {
                    document.documentElement.classList.remove('dark');
                    localStorage.theme = 'light';
                } else {
                    if (document.documentElement.classList.contains('dark')) {
                        document.documentElement.classList.remove('dark');
                        localStorage.theme = 'light';
                    } else {
                        document.documentElement.classList.add('dark');
                        localStorage.theme = 'dark';
                    }
                }
            });
        </script>
    </body>
</html>