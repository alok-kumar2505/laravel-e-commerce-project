<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!DOCTYPE html>
        <html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
            <head>
                <meta charset="utf-8">
                <meta name="viewport" content="width=device-width, initial-scale=1">
                <title>{{ config('app.name', 'Laravel') }} | Home</title>
                <style>
                    :root {
                        color-scheme: light;
                        --bg: #f6f1ea;
                        --panel: rgba(255, 255, 255, 0.82);
                        --panel-strong: #ffffff;
                        --text: #1f1a17;
                        --muted: #6c625c;
                        --accent: #c85d2e;
                        --accent-deep: #8d3d1a;
                        --line: rgba(31, 26, 23, 0.1);
                        --shadow: 0 24px 70px rgba(63, 32, 12, 0.16);
                    }

                    * {
                        box-sizing: border-box;
                    }

                    body {
                        margin: 0;
                        min-height: 100vh;
                        font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
                        color: var(--text);
                        background:
                            radial-gradient(circle at top left, rgba(200, 93, 46, 0.14), transparent 30%),
                            radial-gradient(circle at top right, rgba(141, 61, 26, 0.12), transparent 24%),
                            linear-gradient(180deg, #fbf7f2 0%, var(--bg) 100%);
                    }

                    a {
                        color: inherit;
                        text-decoration: none;
                    }

                    .page {
                        width: min(1180px, calc(100% - 32px));
                        margin: 0 auto;
                        padding: 24px 0 48px;
                    }

                    .topbar,
                    .hero,
                    .section,
                    .footer {
                        backdrop-filter: blur(18px);
                        background: var(--panel);
                        border: 1px solid var(--line);
                        box-shadow: var(--shadow);
                    }

                    .topbar {
                        display: flex;
                        align-items: center;
                        justify-content: space-between;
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
                        background: linear-gradient(135deg, var(--accent), #ea8f45);
                        box-shadow: 0 14px 28px rgba(200, 93, 46, 0.28);
                    }

                    .nav {
                        display: flex;
                        gap: 18px;
                        color: var(--muted);
                        font-size: 0.96rem;
                    }

                    .nav a:hover {
                        color: var(--text);
                    }

                    .cta {
                        display: inline-flex;
                        align-items: center;
                        justify-content: center;
                        gap: 10px;
                        padding: 13px 20px;
                        border-radius: 999px;
                        background: linear-gradient(135deg, var(--accent), #e47f34);
                        color: #fff;
                        font-weight: 700;
                        box-shadow: 0 14px 30px rgba(200, 93, 46, 0.26);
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
                        background: radial-gradient(circle, rgba(200, 93, 46, 0.22), transparent 72%);
                    }

                    .eyebrow {
                        display: inline-flex;
                        align-items: center;
                        gap: 10px;
                        padding: 8px 14px;
                        border-radius: 999px;
                        background: rgba(200, 93, 46, 0.09);
                        color: var(--accent-deep);
                        font-weight: 700;
                        font-size: 0.9rem;
                    }

                    h1 {
                        margin: 18px 0 16px;
                        font-size: clamp(2.8rem, 5vw, 5.2rem);
                        line-height: 0.98;
                        letter-spacing: -0.05em;
                    }

                    .lead {
                        max-width: 640px;
                        font-size: 1.08rem;
                        line-height: 1.75;
                        color: var(--muted);
                    }

                    .hero-actions {
                        display: flex;
                        flex-wrap: wrap;
                        gap: 14px;
                        margin-top: 28px;
                    }

                    .ghost {
                        display: inline-flex;
                        align-items: center;
                        justify-content: center;
                        padding: 13px 20px;
                        border-radius: 999px;
                        background: var(--panel-strong);
                        border: 1px solid var(--line);
                        color: var(--text);
                        font-weight: 700;
                    }

                    .stats {
                        display: grid;
                        grid-template-columns: repeat(3, minmax(0, 1fr));
                        gap: 14px;
                        margin-top: 30px;
                    }

                    .stat {
                        padding: 18px;
                        border-radius: 22px;
                        background: rgba(255, 255, 255, 0.72);
                        border: 1px solid var(--line);
                    }

                    .stat strong {
                        display: block;
                        font-size: 1.45rem;
                        margin-bottom: 6px;
                    }

                    .stat span {
                        color: var(--muted);
                        font-size: 0.95rem;
                    }

                    .showcase {
                        display: grid;
                        gap: 16px;
                        align-content: start;
                    }

                    .promo-card {
                        border-radius: 28px;
                        padding: 24px;
                        background:
                            linear-gradient(160deg, rgba(31, 26, 23, 0.94), rgba(83, 48, 27, 0.92)),
                            #1f1a17;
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

                    .promo-card small,
                    .product-card small,
                    .section-head small {
                        text-transform: uppercase;
                        letter-spacing: 0.16em;
                        opacity: 0.75;
                        font-weight: 700;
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

                    .section {
                        margin-top: 22px;
                        border-radius: 30px;
                        padding: 28px;
                    }

                    .section-head {
                        display: flex;
                        align-items: end;
                        justify-content: space-between;
                        gap: 18px;
                        margin-bottom: 20px;
                    }

                    .section-head h2 {
                        margin: 8px 0 0;
                        font-size: clamp(1.5rem, 3vw, 2.3rem);
                        letter-spacing: -0.03em;
                    }

                    .grid {
                        display: grid;
                        gap: 16px;
                    }

                    .grid.categories {
                        grid-template-columns: repeat(4, minmax(0, 1fr));
                    }

                    .grid.products {
                        grid-template-columns: repeat(4, minmax(0, 1fr));
                    }

                    .category-card,
                    .product-card {
                        border-radius: 24px;
                        background: rgba(255, 255, 255, 0.74);
                        border: 1px solid var(--line);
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

                    .category-card p,
                    .product-card p,
                    .feature-list li {
                        margin: 0;
                        color: var(--muted);
                        line-height: 1.6;
                    }

                    .chip {
                        display: inline-flex;
                        width: fit-content;
                        padding: 7px 12px;
                        border-radius: 999px;
                        background: rgba(200, 93, 46, 0.1);
                        color: var(--accent-deep);
                        font-size: 0.9rem;
                        font-weight: 700;
                    }

                    .product-image {
                        height: 164px;
                        border-radius: 18px;
                        margin-bottom: 14px;
                        background: linear-gradient(135deg, rgba(200, 93, 46, 0.2), rgba(31, 26, 23, 0.06));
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
                        background: rgba(255, 255, 255, 0.3);
                    }

                    .product-image::after {
                        width: 72px;
                        height: 72px;
                        left: 18px;
                        bottom: 16px;
                        background: rgba(141, 61, 26, 0.18);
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

                    .pill-row {
                        display: flex;
                        flex-wrap: wrap;
                        gap: 10px;
                        margin-top: 16px;
                    }

                    .feature-list {
                        list-style: none;
                        display: grid;
                        gap: 12px;
                        margin: 0;
                        padding: 0;
                    }

                    .feature-list li {
                        padding: 14px 16px;
                        border-radius: 18px;
                        background: rgba(255, 255, 255, 0.72);
                        border: 1px solid var(--line);
                    }

                    .footer {
                        margin-top: 22px;
                        border-radius: 28px;
                        padding: 20px 24px;
                        display: flex;
                        justify-content: space-between;
                        gap: 16px;
                        color: var(--muted);
                    }

                    @media (max-width: 960px) {
                        .hero,
                        .grid.categories,
                        .grid.products {
                            grid-template-columns: 1fr 1fr;
                        }

                        .hero {
                            padding: 28px;
                        }
                    }

                    @media (max-width: 720px) {
                        .page {
                            width: min(100% - 20px, 1180px);
                            padding-top: 10px;
                        }

                        .topbar,
                        .footer,
                        .section,
                        .hero {
                            padding: 20px;
                            border-radius: 22px;
                        }

                        .topbar,
                        .footer,
                        .section-head {
                            flex-direction: column;
                            align-items: flex-start;
                        }

                        .nav {
                            flex-wrap: wrap;
                            gap: 12px;
                        }

                        .hero,
                        .grid.categories,
                        .grid.products,
                        .stats {
                            grid-template-columns: 1fr;
                        }

                        h1 {
                            font-size: clamp(2.3rem, 12vw, 3.5rem);
                        }
                    }
                </style>
            </head>
            <body>
                @php
                    $categories = [
                        ['name' => 'New Arrivals', 'desc' => 'Fresh drops for the season with clean styling.'],
                        ['name' => 'Best Sellers', 'desc' => 'High-demand picks customers keep coming back for.'],
                        ['name' => 'Accessories', 'desc' => 'Small upgrades that complete the full look.'],
                        ['name' => 'Bundles', 'desc' => 'Curated sets with better value and faster checkout.'],
                    ];

                    $products = [
                        ['name' => 'Studio Hoodie', 'price' => '$48', 'tag' => 'New'],
                        ['name' => 'Canvas Tote', 'price' => '$22', 'tag' => 'Eco'],
                        ['name' => 'Everyday Sneakers', 'price' => '$76', 'tag' => 'Best'],
                        ['name' => 'Minimal Watch', 'price' => '$110', 'tag' => 'Top'],
                    ];
                @endphp

                <div class="page">
                    <header class="topbar">
                        <div class="brand">
                            <div class="brand-mark">E</div>
                            <div>
                                <div>EchoMart</div>
                                <div style="color: var(--muted); font-size: 0.88rem; font-weight: 500;">Discover Amazing Products</div>
                            </div>
                        </div>

                        <nav class="nav" aria-label="Primary">
                            <a href="#categories">Categories</a>
                            <a href="#products">Products</a>
                            <a href="#features">Why us</a>
                            <a href="#contact">Contact</a>
                        </nav>

                        <a class="cta" href="#products">Shop now</a>
                    </header>

                    <main>
                        <section class="hero">
                            <div>
                                <span class="eyebrow">New season collection</span>
                                <h1>Everything you need to launch a clean ecommerce store.</h1>
                                <p class="lead">This home page is a simple starting point for your Laravel ecommerce project. It gives you a polished storefront feel with hero messaging, featured categories, product cards, and space to grow into authentication, cart, checkout, and admin features later.</p>

                                <div class="hero-actions">
                                    <a class="cta" href="#products">Browse products</a>
                                    <a class="ghost" href="#features">See features</a>
                                </div>

                                <div class="stats">
                                    <div class="stat">
                                        <strong>120+</strong>
                                        <span>Products ready for merchandising</span>
                                    </div>
                                    <div class="stat">
                                        <strong>24h</strong>
                                        <span>Fast setup for your first store flow</span>
                                    </div>
                                    <div class="stat">
                                        <strong>4.9/5</strong>
                                        <span>Customer-style clarity and trust</span>
                                    </div>
                                </div>
                            </div>

                            <aside class="showcase">
                                <div class="promo-card">
                                    <div>
                                        <small>Featured deal</small>
                                        <h2 style="margin: 10px 0 12px; font-size: clamp(2rem, 3vw, 2.8rem); line-height: 1;">Spring edit: essentials with a stronger margin.</h2>
                                        <p style="margin: 0; max-width: 290px; color: rgba(255,255,255,.82); line-height: 1.7;">Highlight your best products, then connect this page to cart and checkout when you are ready.</p>
                                    </div>

                                    <div class="price-badge">Starting at $22</div>
                                </div>

                                <div style="display: grid; gap: 14px; grid-template-columns: repeat(2, minmax(0, 1fr));">
                                    <div class="category-card" style="background: rgba(255,255,255,.84);">
                                        <span class="chip">Fast checkout</span>
                                        <h3>Trusted payment flow</h3>
                                        <p>Space for cards, wallets, or cash on delivery.</p>
                                    </div>
                                    <div class="category-card" style="background: rgba(255,255,255,.84);">
                                        <span class="chip">Mobile ready</span>
                                        <h3>Responsive layout</h3>
                                        <p>Looks clean on desktop and smaller screens.</p>
                                    </div>
                                </div>
                            </aside>
                        </section>

                        <section class="section" id="categories">
                            <div class="section-head">
                                <div>
                                    <small>Categories</small>
                                    <h2>Organize your catalog with simple entry points.</h2>
                                </div>
                                <a class="ghost" href="#products">View all</a>
                            </div>

                            <div class="grid categories">
                                @foreach ($categories as $category)
                                    <article class="category-card">
                                        <span class="chip">Shop</span>
                                        <div>
                                            <h3>{{ $category['name'] }}</h3>
                                            <p>{{ $category['desc'] }}</p>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        </section>

                        <section class="section" id="products">
                            <div class="section-head">
                                <div>
                                    <small>Products</small>
                                    <h2>Featured items for the first store layout.</h2>
                                </div>
                                <a class="ghost" href="#contact">Add your own products</a>
                            </div>

                            <div class="grid products">
                                @foreach ($products as $product)
                                    <article class="product-card">
                                        <div class="product-image"></div>
                                        <small>{{ $product['tag'] }}</small>
                                        <h3>{{ $product['name'] }}</h3>
                                        <p>A simple placeholder card you can connect to your database later.</p>
                                        <div class="product-meta">
                                            <strong>{{ $product['price'] }}</strong>
                                            <a class="ghost" href="#">Details</a>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        </section>

                        <section class="section" id="features">
                            <div class="section-head">
                                <div>
                                    <small>Why this works</small>
                                    <h2>Built to be the first page you can expand from.</h2>
                                </div>
                            </div>

                            <ul class="feature-list">
                                <li>Simple hero section that introduces the store and drives users to browse products.</li>
                                <li>Category and product layouts that can later be wired to models, controllers, and database records.</li>
                                <li>Responsive and self-contained, so it shows output immediately without waiting for a frontend build.</li>
                            </ul>
                        </section>
                    </main>

                    <footer class="footer" id="contact">
                        <div>
                            <strong style="display:block; color: var(--text); margin-bottom: 6px;">EchoMart</strong>
                            <span>Laravel ecommerce starter home page</span>
                        </div>

                        <div>Next step: wire this into products, cart, and checkout.</div>
                    </footer>
                </div>
            </body>
        </html>
