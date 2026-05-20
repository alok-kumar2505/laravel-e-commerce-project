@extends('layouts.storefront', ['title' => 'Jyoti Stores | Premium Clothing'])

@section('content')
<style>
    /* ══════════════════════════════════════════════════════════
       HERO
    ══════════════════════════════════════════════════════════ */
    .hero {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 40px;
        padding: 70px 56px;
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #1e3a8a 100%);
        border-radius: 28px;
        margin-top: 20px;
        overflow: hidden;
        position: relative;
    }
    .hero::before {
        content: '';
        position: absolute;
        width: 600px; height: 600px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(96,165,250,0.12), transparent 70%);
        top: -200px; right: -200px;
        pointer-events: none;
    }
    .hero::after {
        content: '';
        position: absolute;
        width: 300px; height: 300px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(167,139,250,0.1), transparent 70%);
        bottom: -100px; left: 100px;
        pointer-events: none;
    }
    .hero-left { flex: 1; max-width: 580px; z-index: 2; }
    .hero-right {
        flex: 1; display: flex; justify-content: center;
        align-items: center; z-index: 2;
    }
    .hero-img {
        width: 100%; max-width: 480px; border-radius: 24px;
        animation: heroFloat 6s ease-in-out infinite;
        box-shadow: 0 40px 100px rgba(0,0,0,0.5);
        object-fit: cover; aspect-ratio: 4/5;
    }
    @keyframes heroFloat {
        0%,100% { transform: translateY(0px) rotate(-1deg); }
        50%      { transform: translateY(-18px) rotate(1deg); }
    }
    .hero-tag {
        display: inline-flex; align-items: center; gap: 8px;
        background: rgba(255,255,255,0.1);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255,255,255,0.15);
        color: #93c5fd;
        padding: 8px 18px; border-radius: 99px;
        font-size: 0.82rem; font-weight: 700; letter-spacing: .06em;
        text-transform: uppercase; margin-bottom: 22px;
    }
    .hero h1 {
        font-size: clamp(2.6rem, 5vw, 4.4rem);
        line-height: 1.07; font-weight: 900;
        color: #fff; margin: 0 0 20px;
        letter-spacing: -0.02em;
    }
    .hero h1 span { color: #93c5fd; }
    .hero-sub {
        color: #94a3b8; font-size: 1.07rem;
        line-height: 1.7; margin-bottom: 32px;
        max-width: 460px;
    }
    .hero-search {
        display: flex; gap: 10px; max-width: 480px;
        background: rgba(255,255,255,0.08);
        border: 1px solid rgba(255,255,255,0.15);
        border-radius: 16px; padding: 6px 6px 6px 20px;
        backdrop-filter: blur(10px);
    }
    .hero-search input {
        flex: 1; background: none; border: none;
        color: #fff; font-size: 0.95rem; outline: none;
    }
    .hero-search input::placeholder { color: #64748b; }
    .hero-search button {
        background: linear-gradient(135deg, #3b82f6, #6366f1);
        color: #fff; border: none; border-radius: 12px;
        padding: 12px 24px; font-weight: 700; font-size: 0.9rem;
        cursor: pointer; transition: opacity .2s, transform .15s;
        white-space: nowrap;
    }
    .hero-search button:hover { opacity: .88; transform: scale(1.03); }
    .hero-links {
        display: flex; gap: 14px; margin-top: 22px; flex-wrap: wrap;
    }
    .hero-links a {
        padding: 12px 26px; border-radius: 12px;
        font-size: 0.9rem; font-weight: 700;
        text-decoration: none; transition: all .2s;
    }
    .hero-links .btn-primary {
        background: linear-gradient(135deg, #3b82f6, #6366f1);
        color: #fff;
    }
    .hero-links .btn-primary:hover { opacity: .88; transform: translateY(-2px); }
    .hero-links .btn-ghost {
        background: rgba(255,255,255,0.08);
        border: 1px solid rgba(255,255,255,0.2);
        color: #e2e8f0;
    }
    .hero-links .btn-ghost:hover { background: rgba(255,255,255,0.15); }
    /* stats row */
    .hero-stats { display: flex; gap: 28px; margin-top: 32px; }
    .hero-stat .num { font-size: 1.6rem; font-weight: 900; color: #fff; }
    .hero-stat .lbl { font-size: 0.76rem; color: #64748b; text-transform: uppercase; letter-spacing: .06em; margin-top: 2px; }

    /* ══════════════════════════════════════════════════════════
       CATEGORIES
    ══════════════════════════════════════════════════════════ */
    .cats-wrap { display: flex; gap: 14px; overflow-x: auto; padding-bottom: 6px; scrollbar-width: none; }
    .cats-wrap::-webkit-scrollbar { display: none; }
    .cat-chip {
        display: flex; flex-direction: column; align-items: center; gap: 8px;
        min-width: 110px; text-decoration: none;
        transition: transform .2s;
    }
    .cat-chip:hover { transform: translateY(-4px); }
    .cat-icon-box {
        width: 80px; height: 80px; border-radius: 50%;
        background: var(--surface-strong);
        border: 2px solid var(--line);
        display: grid; place-items: center;
        font-size: 1.8rem;
        transition: border-color .2s, box-shadow .2s;
    }
    .cat-chip:hover .cat-icon-box {
        border-color: #3b82f6;
        box-shadow: 0 8px 24px rgba(59,130,246,0.2);
    }
    .cat-label {
        font-size: 0.8rem; font-weight: 700;
        color: var(--text); text-align: center; line-height: 1.3;
    }

    /* ══════════════════════════════════════════════════════════
       PROMO BANNERS
    ══════════════════════════════════════════════════════════ */
    .promo-grid {
        display: grid;
        grid-template-columns: 1.6fr 1fr 1fr;
        gap: 18px;
        margin-top: 8px;
    }
    .promo-card {
        border-radius: 22px; overflow: hidden;
        position: relative; text-decoration: none; display: block;
        transition: transform .25s, box-shadow .25s;
    }
    .promo-card:hover { transform: translateY(-4px); box-shadow: 0 20px 50px rgba(0,0,0,0.25); }
    .promo-card img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .promo-card.tall img { min-height: 340px; }
    .promo-card.short img { min-height: 160px; }
    .promo-overlay {
        position: absolute; inset: 0;
        background: linear-gradient(to top, rgba(0,0,0,0.72) 0%, rgba(0,0,0,0.1) 60%);
        display: flex; flex-direction: column; justify-content: flex-end;
        padding: 24px;
    }
    .promo-label {
        font-size: 0.7rem; font-weight: 800; letter-spacing: .12em;
        text-transform: uppercase; color: #93c5fd; margin-bottom: 4px;
    }
    .promo-title { font-size: 1.3rem; font-weight: 900; color: #fff; line-height: 1.3; }
    .promo-cta {
        display: inline-flex; align-items: center; gap: 6px;
        margin-top: 12px; font-size: 0.82rem; font-weight: 700;
        color: #fff; background: rgba(255,255,255,0.2);
        backdrop-filter: blur(6px);
        padding: 7px 16px; border-radius: 99px;
        width: fit-content;
        transition: background .2s;
    }
    .promo-card:hover .promo-cta { background: rgba(59,130,246,0.7); }

    /* ══════════════════════════════════════════════════════════
       PRODUCT CARDS
    ══════════════════════════════════════════════════════════ */
    .section-label {
        font-size: 0.75rem; font-weight: 800; letter-spacing: .1em;
        text-transform: uppercase; color: #3b82f6; margin-bottom: 6px;
    }
    .products-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
    }
    .p-card {
        background: var(--surface-strong);
        border: 1px solid var(--line);
        border-radius: 20px; overflow: hidden;
        transition: transform .3s cubic-bezier(.4,0,.2,1), box-shadow .3s, border-color .3s;
        display: flex; flex-direction: column;
    }
    .p-card:hover {
        transform: translateY(-7px);
        box-shadow: 0 24px 56px rgba(59,130,246,0.14);
        border-color: rgba(59,130,246,0.3);
    }
    .p-img {
        width: 100%; aspect-ratio: 4/5; max-height: 260px;
        overflow: hidden; background: var(--bg); position: relative;
    }
    .p-img img {
        width: 100%; height: 100%; object-fit: cover;
        transition: transform .55s ease;
    }
    .p-card:hover .p-img img { transform: scale(1.08); }
    .p-badge {
        position: absolute; top: 12px; left: 12px;
        background: linear-gradient(135deg, #3b82f6, #6366f1);
        color: #fff; font-size: 0.68rem; font-weight: 800;
        letter-spacing: .05em; text-transform: uppercase;
        padding: 4px 12px; border-radius: 99px;
    }
    .p-wish {
        position: absolute; top: 12px; right: 12px;
        width: 32px; height: 32px; border-radius: 50%;
        background: rgba(255,255,255,0.9);
        display: grid; place-items: center;
        font-size: 0.9rem; cursor: pointer;
        transition: transform .2s;
    }
    .p-wish:hover { transform: scale(1.2); }
    .p-body { padding: 16px 18px 20px; flex: 1; display: flex; flex-direction: column; }
    .p-cat  { font-size: 0.68rem; font-weight: 800; letter-spacing: .07em; text-transform: uppercase; color: #3b82f6; margin-bottom: 6px; }
    .p-name { font-size: 0.95rem; font-weight: 700; line-height: 1.4; color: var(--text); margin: 0 0 8px; }
    .p-desc {
        font-size: 0.78rem; color: var(--muted); line-height: 1.65; flex: 1; margin-bottom: 14px;
        display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
    }
    .p-foot { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
    .p-price { font-size: 1.2rem; font-weight: 900; color: var(--text); }
    .p-price span { font-size: 0.75rem; font-weight: 500; color: var(--muted); }
    .add-btn {
        padding: 9px 18px; border-radius: 99px;
        background: linear-gradient(135deg, #3b82f6, #6366f1);
        color: #fff; font-size: 0.8rem; font-weight: 800; border: none; cursor: pointer;
        transition: opacity .2s, transform .15s; white-space: nowrap;
    }
    .add-btn:hover { opacity: .85; transform: scale(1.04); }

    /* ══════════════════════════════════════════════════════════
       FEATURE STRIP
    ══════════════════════════════════════════════════════════ */
    .feature-strip {
        display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px;
    }
    .feature-box {
        background: var(--surface-strong); border: 1px solid var(--line);
        border-radius: 18px; padding: 22px 20px;
        display: flex; align-items: center; gap: 16px;
        transition: border-color .2s, transform .2s;
    }
    .feature-box:hover { border-color: rgba(59,130,246,0.3); transform: translateY(-3px); }
    .feature-icon { font-size: 1.8rem; flex-shrink: 0; }
    .feature-title { font-weight: 800; font-size: 0.9rem; }
    .feature-sub { font-size: 0.74rem; color: var(--muted); margin-top: 2px; }

    /* ══════════════════════════════════════════════════════════
       RESPONSIVE
    ══════════════════════════════════════════════════════════ */
    @media (max-width: 1100px) {
        .products-grid { grid-template-columns: repeat(3, 1fr); }
    }
    @media (max-width: 900px) {
        .hero { flex-direction: column; padding: 40px 24px; text-align: center; }
        .hero-right { display: none; }
        .hero-search { max-width: 100%; }
        .hero-stats, .hero-links { justify-content: center; }
        .promo-grid { grid-template-columns: 1fr; }
        .feature-strip { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 760px) {
        .products-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 480px) {
        .products-grid { grid-template-columns: 1fr; }
        .feature-strip { grid-template-columns: 1fr; }
    }
</style>

{{-- ══ HERO ══════════════════════════════════════════════════════════════════ --}}
<section class="hero">
    <div class="hero-left">
        <div class="hero-tag">✦ New Collection 2025</div>
        <h1>Dress to<br><span>Impress.</span></h1>
        <p class="hero-sub">
            Discover {{ $totalProducts }}+ handpicked clothing styles across {{ $categories->count() }} categories.
            Premium quality. Unbeatable prices. Delivered to your doorstep.
        </p>
        <div class="hero-search">
            <form method="GET" action="{{ route('collections.index') }}" style="display:contents;">
                <input type="search" name="search" placeholder="Search shirts, kurtis, lehengas…" value="{{ $search ?? '' }}">
                <button type="submit">Search →</button>
            </form>
        </div>
        <div class="hero-links">
            <a href="#trending" class="btn-primary">🔥 Shop Trending</a>
            <a href="{{ route('collections.index') }}" class="btn-ghost">All Collections →</a>
        </div>
        <div class="hero-stats">
            <div class="hero-stat">
                <div class="num">{{ $totalProducts }}+</div>
                <div class="lbl">Products</div>
            </div>
            <div class="hero-stat">
                <div class="num">{{ $categories->count() }}</div>
                <div class="lbl">Categories</div>
            </div>
            <div class="hero-stat">
                <div class="num">100%</div>
                <div class="lbl">Quality</div>
            </div>
        </div>
    </div>
    <div class="hero-right">
        <img class="hero-img"
             src="https://images.unsplash.com/photo-1483985988355-763728e1935b?w=700&q=85"
             alt="Fashion Collection">
    </div>
</section>

{{-- ══ CATEGORIES ═══════════════════════════════════════════════════════════ --}}
@php
$catIcons = [
    'mens-wear'          => '👔',
    'womens-wear'        => '👗',
    'kids-wear'          => '🧸',
    'traditional-ethnic' => '✨',
    'winterwear'         => '🧥',
    'activewear-sports'  => '🏃',
];
@endphp
<section class="panel" id="categories">
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:22px; flex-wrap:wrap; gap:10px;">
        <div>
            <div class="section-label">Browse</div>
            <h2 style="font-size:1.75rem; margin:0; font-weight:900;">Shop by Category</h2>
        </div>
        <a class="ghost" href="{{ route('collections.index') }}" style="font-size:0.88rem; padding:10px 20px; border-radius:99px;">
            View All →
        </a>
    </div>
    <div class="cats-wrap">
        @foreach ($categories as $category)
            <a href="{{ route('collections.index', ['category' => $category->slug]) }}" class="cat-chip">
                <div class="cat-icon-box">{{ $catIcons[$category->slug] ?? '🛍️' }}</div>
                <span class="cat-label">{{ $category->name }}</span>
            </a>
        @endforeach
    </div>
</section>

{{-- ══ PROMO BANNERS ═════════════════════════════════════════════════════════ --}}
<div class="promo-grid">
    {{-- Large left --}}
    <a href="{{ route('collections.index', ['category' => 'womens-wear']) }}" class="promo-card tall">
        <img src="https://images.unsplash.com/photo-1581044777550-4cfa60707c03?w=700&q=85" alt="Women's Wear">
        <div class="promo-overlay">
            <div class="promo-label">Best Sellers</div>
            <div class="promo-title">Women's Fashion</div>
            <div class="promo-cta">Shop Now →</div>
        </div>
    </a>
    {{-- Right column --}}
    <div style="display:flex; flex-direction:column; gap:18px;">
        <a href="{{ route('collections.index', ['category' => 'mens-wear']) }}" class="promo-card short">
            <img src="https://images.unsplash.com/photo-1617137984095-74e4e5e3613f?w=500&q=85" alt="Men's Wear">
            <div class="promo-overlay">
                <div class="promo-label">Hot Deal</div>
                <div class="promo-title">Men's Collection</div>
                <div class="promo-cta">Explore →</div>
            </div>
        </a>
        <a href="{{ route('collections.index', ['category' => 'traditional-ethnic']) }}" class="promo-card short">
            <img src="https://images.unsplash.com/photo-1610030469983-98e550d6193c?w=500&q=85" alt="Ethnic Wear">
            <div class="promo-overlay">
                <div class="promo-label">New Arrivals</div>
                <div class="promo-title">Traditional Wear</div>
                <div class="promo-cta">View →</div>
            </div>
        </a>
    </div>
    {{-- Third column --}}
    <div style="display:flex; flex-direction:column; gap:18px;">
        <a href="{{ route('collections.index', ['category' => 'winterwear']) }}" class="promo-card short">
            <img src="https://images.unsplash.com/photo-1539533018447-63fcce2678e3?w=500&q=85" alt="Winterwear">
            <div class="promo-overlay">
                <div class="promo-label">Season Pick</div>
                <div class="promo-title">Winterwear</div>
                <div class="promo-cta">Shop →</div>
            </div>
        </a>
        <a href="{{ route('collections.index', ['category' => 'activewear-sports']) }}" class="promo-card short">
            <img src="https://images.unsplash.com/photo-1506629082955-511b1aa562c8?w=500&q=85" alt="Activewear">
            <div class="promo-overlay">
                <div class="promo-label">Trending</div>
                <div class="promo-title">Activewear</div>
                <div class="promo-cta">View →</div>
            </div>
        </a>
    </div>
</div>

{{-- ══ TRENDING PRODUCTS ═════════════════════════════════════════════════════ --}}
<section class="panel" id="trending">
    <div style="display:flex; align-items:flex-end; justify-content:space-between; gap:18px; margin-bottom:28px; flex-wrap:wrap;">
        <div>
            <div class="section-label">🔥 Trending Now</div>
            <h2 style="font-size:1.8rem; margin:0; font-weight:900;">Top Picks This Week</h2>
            <p class="muted" style="margin-top:6px;">Loved and purchased by hundreds of happy customers.</p>
        </div>
        <a class="cta" href="{{ route('collections.index') }}" style="padding:11px 24px; font-size:0.88rem; border-radius:99px;">
            View All {{ $totalProducts }} Products →
        </a>
    </div>

    <div class="products-grid">
        @forelse ($products as $product)
            <article class="p-card">
                <a href="{{ route('product.show', $product->slug) }}" style="display:block; text-decoration:none; color:inherit;">
                <div class="p-img">
                    @if($product->image_url)
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy">
                    @else
                        <div style="width:100%;height:100%;display:grid;place-items:center;font-size:3rem;">👗</div>
                    @endif
                    <div class="p-badge">Trending</div>
                    <div class="p-wish">❤</div>
                </div>
                <div class="p-body">
                    <div class="p-cat">{{ $product->category->name ?? 'Clothing' }}</div>
                    <h3 class="p-name">{{ $product->name }}</h3>
                    <p class="p-desc">{{ $product->description }}</p>
                </div>
                </a>
                <div class="p-body" style="padding-top:0;">
                    <div class="p-foot">
                        <div class="p-price">₹{{ number_format($product->price, 0) }}</div>
                        <form method="POST" action="/cart/add/{{ $product->id }}">
                            @csrf
                            <button class="add-btn" type="submit">+ Add</button>
                        </form>
                    </div>
                </div>
            </article>
        @empty
            <div style="grid-column:1/-1; text-align:center; padding:60px 20px;">
                <span style="font-size:3rem;">👗</span>
                <p style="font-size:1.1rem; font-weight:700; margin-top:12px;">No products yet. Check back soon!</p>
            </div>
        @endforelse
    </div>
</section>

{{-- ══ FEATURES STRIP ════════════════════════════════════════════════════════ --}}
<div class="feature-strip">
    @foreach([
        ['🚚', 'Free Delivery',    'On orders above ₹499'],
        ['🔄', 'Easy Returns',     '30-day hassle-free returns'],
        ['🔒', 'Secure Payments',  'Razorpay & COD accepted'],
        ['📞', '24/7 Support',     'jyotistores25@gmail.com'],
    ] as $f)
    <div class="feature-box">
        <div class="feature-icon">{{ $f[0] }}</div>
        <div>
            <div class="feature-title">{{ $f[1] }}</div>
            <div class="feature-sub">{{ $f[2] }}</div>
        </div>
    </div>
    @endforeach
</div>

@endsection