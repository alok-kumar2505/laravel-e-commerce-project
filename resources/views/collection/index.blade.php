@extends('layouts.storefront', ['title' => 'EchoMart | Collections'])

@section('content')
<style>
    /* ── Header ─────────────────────────────────────────────── */
    .collection-header {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 50%, #1e3a8a 100%);
        border-radius: 24px;
        padding: 48px 40px;
        color: #fff;
        margin-bottom: 32px;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    .collection-header::after {
        content: '';
        position: absolute;
        width: 400px; height: 400px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(96,165,250,0.15), transparent 70%);
        top: -150px; left: -150px;
        pointer-events: none;
    }

    /* ── Filter Bar ─────────────────────────────────────────── */
    .filter-bar {
        display: flex;
        gap: 16px;
        align-items: center;
        background: var(--surface-strong);
        border: 1px solid var(--line);
        padding: 16px 24px;
        border-radius: 20px;
        margin-bottom: 32px;
        flex-wrap: wrap;
    }
    .filter-bar input[type="search"] {
        flex: 1;
        min-width: 250px;
        padding: 12px 18px;
        border-radius: 12px;
        border: 1px solid var(--line);
        background: var(--bg);
        color: var(--text);
        font-size: 0.95rem;
    }
    .filter-bar select {
        padding: 12px 18px;
        border-radius: 12px;
        border: 1px solid var(--line);
        background: var(--bg);
        color: var(--text);
        font-size: 0.95rem;
        cursor: pointer;
    }

    /* ── Product Grid ───────────────────────────────────────── */
    .products-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
    }
    @media (max-width: 1100px) { .products-grid { grid-template-columns: repeat(3, 1fr); } }
    @media (max-width: 760px)  { .products-grid { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 480px)  { .products-grid { grid-template-columns: 1fr; } }

    /* ── Product Card ───────────────────────────────────────── */
    .p-card {
        background: var(--surface-strong);
        border: 1px solid var(--line);
        border-radius: 20px;
        overflow: hidden;
        transition: transform .3s cubic-bezier(.4,0,.2,1), box-shadow .3s;
        display: flex;
        flex-direction: column;
    }
    .p-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 20px 50px rgba(37,99,235,0.13);
        border-color: rgba(37,99,235,0.22);
    }
    .p-img {
        width: 100%; aspect-ratio: 4/5; max-height: 260px;
        overflow: hidden;
        background: var(--bg);
        position: relative;
    }
    .p-img img {
        width: 100%; height: 100%;
        object-fit: cover;
        transition: transform .5s ease;
    }
    .p-card:hover .p-img img { transform: scale(1.07); }

    .p-badge {
        position: absolute; top: 12px; left: 12px;
        background: linear-gradient(135deg, var(--accent), #6366f1);
        color: #fff; font-size: 0.72rem; font-weight: 700;
        letter-spacing: .04em; text-transform: uppercase;
        padding: 4px 11px; border-radius: 99px;
    }
    .p-body { padding: 18px 18px 20px; flex: 1; display: flex; flex-direction: column; }
    .p-cat  { font-size: 0.72rem; font-weight: 700; letter-spacing:.06em; text-transform:uppercase; color: var(--muted); margin-bottom: 6px; }
    .p-name { font-size: 0.97rem; font-weight: 700; line-height: 1.4; color: var(--text); margin: 0 0 6px; }
    .p-desc { font-size: 0.8rem; color: var(--muted); line-height: 1.6; flex: 1; margin-bottom: 14px;
        display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    .p-foot { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
    .p-price { font-size: 1.15rem; font-weight: 800; color: var(--accent); }
    .add-btn {
        padding: 7px 16px; border-radius: 99px;
        background: linear-gradient(135deg, var(--accent), #6366f1);
        color: #fff; font-size: 0.8rem; font-weight: 700; border: none; cursor: pointer;
        transition: opacity .2s, transform .15s;
        white-space: nowrap;
    }
    .add-btn:hover { opacity: .88; transform: scale(1.03); }
</style>

<div class="collection-header">
    <span class="eyebrow" style="background: rgba(255,255,255,0.12); color: #93c5fd; margin-bottom: 12px; display: inline-block;">All Collections</span>
    <h1 style="font-size: clamp(2rem, 4vw, 3.5rem); margin: 0 0 16px;">
        @if($category === 'all')
            Discover the Latest Trends
        @else
            {{ $categories->where('slug', $category)->first()->name ?? 'Collection' }}
        @endif
    </h1>
    <p class="lead" style="color: #cbd5e1; max-width: 600px; margin: 0 auto;">
        Browse our extensive catalog of premium quality clothing and apparel.
    </p>
</div>

<form method="GET" action="{{ route('collections.index') }}" class="filter-bar">
    <input
        type="search"
        name="search"
        placeholder="Search for shirts, dresses, jackets..."
        value="{{ $search }}"
    >

    <select name="category">
        <option value="all" @selected($category === 'all')>All Categories</option>
        @foreach ($categories as $item)
            <option value="{{ $item->slug }}" @selected($category === $item->slug)>{{ $item->name }}</option>
        @endforeach
    </select>

    <button class="cta" type="submit" style="padding: 12px 24px; border-radius: 12px;">Apply Filter</button>
</form>

<div class="products-grid">
    @forelse ($products as $product)
        <article class="p-card">
            <a href="{{ route('product.show', $product->slug) }}" style="display:block; text-decoration:none; color:inherit;">
            <div class="p-img">
                @if($product->image_url)
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy">
                @else
                    <div style="width:100%;height:100%;display:grid;place-items:center;font-size:2.5rem;">👗</div>
                @endif
                <div class="p-badge">New</div>
            </div>
            <div class="p-body">
                <div class="p-cat">{{ $product->category->name ?? 'Category' }}</div>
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
        <div class="notice" style="grid-column: 1 / -1; text-align: center; padding: 60px 20px;">
            <span style="font-size: 3rem; display: block; margin-bottom: 16px;">🔍</span>
            <strong style="display:block; font-size: 1.2rem; margin-bottom: 8px;">No products match your filter.</strong>
            <span class="muted">Clear the search or choose another category to see more products.</span>
            <br><br>
            <a href="{{ route('collections.index') }}" class="ghost">Clear Filters</a>
        </div>
    @endforelse
</div>

@endsection