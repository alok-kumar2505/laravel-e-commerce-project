@extends('layouts.storefront', ['title' => $product->name . ' | Jyoti Stores'])

@section('content')
<style>
/* ══════════════════════════════════════════════════════════
   PRODUCT DETAIL PAGE
══════════════════════════════════════════════════════════ */

/* Breadcrumb */
.breadcrumb {
    display: flex; align-items: center; gap: 8px;
    font-size: 0.82rem; color: var(--muted);
    margin-bottom: 28px; flex-wrap: wrap;
}
.breadcrumb a { color: var(--muted); text-decoration: none; }
.breadcrumb a:hover { color: var(--accent); }
.breadcrumb span { color: var(--text); font-weight: 600; }

/* Main grid */
.pd-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 52px;
    align-items: start;
}

/* Image */
.pd-image-wrap {
    border-radius: 24px; overflow: hidden;
    border: 1px solid var(--line);
    aspect-ratio: 1/1;
    max-height: 480px;
    background: var(--surface-strong);
    position: sticky; top: 100px;
}
.pd-image-wrap img {
    width: 100%; height: 100%; object-fit: cover;
    transition: transform .6s ease;
}
.pd-image-wrap:hover img { transform: scale(1.04); }

/* Info column */
.pd-category {
    font-size: 0.72rem; font-weight: 800; letter-spacing: .1em;
    text-transform: uppercase; color: #3b82f6; margin-bottom: 10px;
}
.pd-title {
    font-size: clamp(1.5rem, 3vw, 2.2rem);
    font-weight: 900; line-height: 1.2;
    margin: 0 0 16px;
}
/* Star rating display */
.stars-display { display: flex; align-items: center; gap: 8px; margin-bottom: 20px; }
.stars { display: flex; gap: 2px; }
.star-filled { color: #f59e0b; font-size: 1.05rem; }
.star-empty  { color: var(--line); font-size: 1.05rem; }
.review-count { font-size: 0.82rem; color: var(--muted); }

.pd-price {
    font-size: 2.2rem; font-weight: 900;
    color: var(--text); margin-bottom: 8px;
}
.pd-price-sub { font-size: 0.8rem; color: var(--muted); margin-bottom: 24px; }

.pd-desc {
    font-size: 0.95rem; line-height: 1.8;
    color: var(--muted); margin-bottom: 28px;
    border-top: 1px solid var(--line);
    padding-top: 20px;
}

/* CTA buttons */
.pd-actions { display: flex; gap: 14px; margin-bottom: 28px; flex-wrap: wrap; }
.pd-actions form { display: contents; }
.btn-add {
    flex: 1; min-width: 160px;
    padding: 15px 28px; border-radius: 14px;
    background: linear-gradient(135deg, #3b82f6, #6366f1);
    color: #fff; font-size: 1rem; font-weight: 800;
    border: none; cursor: pointer;
    transition: opacity .2s, transform .2s;
    text-align: center; text-decoration: none;
    display: inline-flex; align-items: center; justify-content: center; gap: 8px;
}
.btn-add:hover { opacity: .88; transform: translateY(-2px); }
.btn-wishlist {
    padding: 15px 20px; border-radius: 14px;
    background: var(--surface-strong); border: 1.5px solid var(--line);
    color: var(--text); font-size: 1.2rem; cursor: pointer;
    transition: border-color .2s, transform .2s;
}
.btn-wishlist:hover { border-color: #ef4444; color: #ef4444; transform: translateY(-2px); }

/* Trust badges */
.trust-grid {
    display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px;
    margin-bottom: 24px;
}
.trust-item {
    display: flex; align-items: center; gap: 10px;
    background: var(--surface-strong);
    border: 1px solid var(--line); border-radius: 12px;
    padding: 12px 14px;
    font-size: 0.82rem;
}
.trust-icon { font-size: 1.3rem; flex-shrink: 0; }
.trust-label { font-weight: 700; }
.trust-sub { font-size: 0.72rem; color: var(--muted); }

/* Delivery info */
.delivery-box {
    background: var(--surface-strong);
    border: 1px solid var(--line); border-radius: 14px;
    padding: 16px 18px;
    display: flex; align-items: center; gap: 14px;
    font-size: 0.88rem;
}
.delivery-box strong { display: block; margin-bottom: 2px; }

/* ══ REVIEWS SECTION ══ */
.reviews-section { margin-top: 60px; }
.section-head-row {
    display: flex; align-items: center; justify-content: space-between;
    gap: 16px; margin-bottom: 32px; flex-wrap: wrap;
}
.section-eyebrow { font-size: 0.75rem; font-weight: 800; letter-spacing: .1em; text-transform: uppercase; color: #3b82f6; margin-bottom: 6px; }
.section-title { font-size: 1.7rem; font-weight: 900; margin: 0; }

/* Rating overview card */
.rating-overview {
    display: grid; grid-template-columns: auto 1fr; gap: 32px;
    align-items: center;
    background: var(--surface-strong); border: 1px solid var(--line);
    border-radius: 20px; padding: 28px 32px;
    margin-bottom: 32px;
}
.rating-big { text-align: center; }
.rating-big .num { font-size: 4rem; font-weight: 900; line-height: 1; color: var(--text); }
.rating-big .max { font-size: 1rem; color: var(--muted); }
.rating-big .stars { justify-content: center; margin: 8px 0; }
.rating-big .total { font-size: 0.78rem; color: var(--muted); }
.rating-bars { display: flex; flex-direction: column; gap: 8px; }
.rating-bar-row { display: flex; align-items: center; gap: 10px; font-size: 0.82rem; }
.rating-bar-label { width: 40px; color: var(--muted); font-weight: 600; }
.rating-bar-track { flex: 1; height: 8px; border-radius: 99px; background: var(--line); overflow: hidden; }
.rating-bar-fill { height: 100%; border-radius: 99px; background: linear-gradient(90deg, #f59e0b, #f97316); }
.rating-bar-count { width: 30px; color: var(--muted); text-align: right; }

/* Individual review card */
.review-card {
    background: var(--surface-strong); border: 1px solid var(--line);
    border-radius: 18px; padding: 22px 24px; margin-bottom: 16px;
}
.review-header { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; margin-bottom: 10px; }
.reviewer-info { display: flex; align-items: center; gap: 12px; }
.reviewer-avatar {
    width: 40px; height: 40px; border-radius: 50%;
    background: linear-gradient(135deg, #3b82f6, #6366f1);
    display: grid; place-items: center;
    font-weight: 900; font-size: 1rem; color: #fff; flex-shrink: 0;
}
.reviewer-name { font-weight: 700; font-size: 0.92rem; }
.review-date { font-size: 0.74rem; color: var(--muted); margin-top: 2px; }
.review-title { font-weight: 800; font-size: 0.95rem; margin-bottom: 6px; }
.review-body { font-size: 0.88rem; color: var(--muted); line-height: 1.7; }
.verified-badge {
    font-size: 0.7rem; font-weight: 700;
    background: rgba(34,197,94,0.12); color: #16a34a;
    padding: 3px 10px; border-radius: 99px;
    white-space: nowrap;
}

/* Review form */
.review-form-wrap {
    background: var(--surface-strong); border: 1px solid var(--line);
    border-radius: 20px; padding: 28px 28px;
    margin-bottom: 32px;
}
.review-form-wrap h3 { font-size: 1.1rem; font-weight: 900; margin: 0 0 20px; }
.star-picker { display: flex; gap: 6px; margin-bottom: 20px; }
.star-pick-btn {
    font-size: 1.6rem; background: none; border: none; cursor: pointer;
    transition: transform .15s; line-height: 1;
}
.star-pick-btn:hover { transform: scale(1.3); }
.form-field { margin-bottom: 16px; }
.form-field label { display: block; font-size: 0.82rem; font-weight: 700; margin-bottom: 6px; }
.form-field input,
.form-field textarea {
    width: 100%; padding: 12px 16px;
    border: 1.5px solid var(--line); border-radius: 12px;
    background: var(--bg); color: var(--text); font-size: 0.9rem;
    outline: none; transition: border-color .2s;
    box-sizing: border-box;
}
.form-field input:focus,
.form-field textarea:focus { border-color: #3b82f6; }
.submit-review-btn {
    padding: 13px 28px; border-radius: 12px;
    background: linear-gradient(135deg, #3b82f6, #6366f1);
    color: #fff; font-weight: 800; font-size: 0.95rem;
    border: none; cursor: pointer; transition: opacity .2s, transform .2s;
}
.submit-review-btn:hover { opacity: .88; transform: translateY(-2px); }

/* Related products */
.related-grid {
    display: grid; grid-template-columns: repeat(4, 1fr); gap: 18px;
    margin-top: 32px;
}
.rp-card {
    background: var(--surface-strong); border: 1px solid var(--line);
    border-radius: 18px; overflow: hidden; text-decoration: none;
    transition: transform .25s, box-shadow .25s, border-color .25s;
    display: flex; flex-direction: column;
}
.rp-card:hover { transform: translateY(-5px); box-shadow: 0 16px 40px rgba(59,130,246,0.13); border-color: rgba(59,130,246,0.25); }
.rp-img { aspect-ratio: 1/1; overflow: hidden; background: var(--bg); max-height: 180px; }
.rp-img img { width: 100%; height: 100%; object-fit: cover; transition: transform .5s; }
.rp-card:hover .rp-img img { transform: scale(1.07); }
.rp-body { padding: 14px 16px 18px; }
.rp-name { font-size: 0.88rem; font-weight: 700; color: var(--text); margin-bottom: 6px; line-height: 1.3; }
.rp-price { font-size: 1rem; font-weight: 900; color: #3b82f6; }

/* Responsive */
@media (max-width: 900px) {
    .pd-grid { grid-template-columns: 1fr; gap: 28px; }
    .pd-image-wrap { position: static; aspect-ratio: 1/1; max-height: 320px; }
    .rating-overview { grid-template-columns: 1fr; }
    .related-grid { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 500px) {
    .trust-grid { grid-template-columns: 1fr; }
    .related-grid { grid-template-columns: repeat(2, 1fr); }
}
</style>

{{-- ── Breadcrumb ─────────────────────────────────────────────────────────── --}}
<nav class="breadcrumb">
    <a href="/">Home</a> <span style="opacity:.4;">›</span>
    <a href="{{ route('collections.index') }}">Collections</a> <span style="opacity:.4;">›</span>
    @if($product->category)
        <a href="{{ route('collections.index', ['category' => $product->category->slug]) }}">{{ $product->category->name }}</a>
        <span style="opacity:.4;">›</span>
    @endif
    <span>{{ $product->name }}</span>
</nav>

{{-- ── Flash message ──────────────────────────────────────────────────────── --}}
@if(session('status'))
    <div style="background: rgba(34,197,94,0.12); border: 1px solid rgba(34,197,94,0.3); color: #16a34a; padding: 14px 20px; border-radius: 12px; font-weight: 600; margin-bottom: 24px; display: flex; align-items: center; gap: 10px;">
        ✓ {{ session('status') }}
    </div>
@endif

{{-- ── Main Product Grid ──────────────────────────────────────────────────── --}}
<div class="pd-grid">

    {{-- Left: Image --}}
    <div class="pd-image-wrap">
        @if($product->image_url)
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
        @else
            <div style="width:100%;height:100%;display:grid;place-items:center;font-size:4rem;">👗</div>
        @endif
    </div>

    {{-- Right: Info --}}
    <div>
        <div class="pd-category">{{ $product->category->name ?? 'Clothing' }}</div>
        <h1 class="pd-title">{{ $product->name }}</h1>

        {{-- Star rating --}}
        <div class="stars-display">
            <div class="stars">
                @for($i = 1; $i <= 5; $i++)
                    @if($i <= round($avgRating ?? 0))
                        <span class="star-filled">★</span>
                    @else
                        <span class="star-empty">★</span>
                    @endif
                @endfor
            </div>
            <span style="font-weight: 700; font-size: 0.92rem;">{{ $avgRating ? number_format($avgRating, 1) : 'No ratings' }}</span>
            <span class="review-count">({{ $product->reviews->count() }} {{ Str::plural('review', $product->reviews->count()) }})</span>
        </div>

        <div class="pd-price">₹{{ number_format($product->price, 0) }}</div>
        <div class="pd-price-sub">Inclusive of all taxes &nbsp;·&nbsp; Free delivery above ₹499</div>

        <div class="pd-desc">{{ $product->description }}</div>

        {{-- CTA --}}
        <div class="pd-actions">
            <form method="POST" action="/cart/add/{{ $product->id }}">
                @csrf
                <button class="btn-add" type="submit">🛒 Add to Cart</button>
            </form>
            <button class="btn-wishlist" title="Add to wishlist">♡</button>
        </div>

        {{-- Trust badges --}}
        <div class="trust-grid">
            <div class="trust-item">
                <div class="trust-icon">🚚</div>
                <div>
                    <div class="trust-label">Free Delivery</div>
                    <div class="trust-sub">On orders above ₹499</div>
                </div>
            </div>
            <div class="trust-item">
                <div class="trust-icon">💵</div>
                <div>
                    <div class="trust-label">COD Available</div>
                    <div class="trust-sub">Pay on delivery</div>
                </div>
            </div>
            <div class="trust-item">
                <div class="trust-icon">🔄</div>
                <div>
                    <div class="trust-label">Easy Returns</div>
                    <div class="trust-sub">30-day return policy</div>
                </div>
            </div>
            <div class="trust-item">
                <div class="trust-icon">🔁</div>
                <div>
                    <div class="trust-label">Replacement</div>
                    <div class="trust-sub">Defective items replaced</div>
                </div>
            </div>
        </div>

        {{-- Delivery estimate --}}
        <div class="delivery-box">
            <span style="font-size: 1.6rem;">📦</span>
            <div>
                <strong>Estimated Delivery: 3–7 Business Days</strong>
                <span style="color: var(--muted); font-size: 0.8rem;">Ships from Motihari, Bihar · Jyoti Stores</span>
            </div>
        </div>

        {{-- Product details accordion --}}
        <div style="margin-top: 24px; border: 1px solid var(--line); border-radius: 16px; overflow: hidden;">
            @foreach([
                ['📋', 'Product Details', $product->description],
                ['🧺', 'Wash & Care', 'Machine wash cold with like colors. Do not bleach. Tumble dry low. Warm iron if needed. Dry clean recommended for embellished pieces.'],
                ['📦', 'Shipping & Returns', 'Free delivery on orders above ₹499. Easy 30-day returns from the date of delivery. Replacement available for defective or wrong items.'],
            ] as [$icon, $heading, $body])
            <details style="border-bottom: 1px solid var(--line);">
                <summary style="padding: 16px 20px; cursor: pointer; font-weight: 700; font-size: 0.92rem; display: flex; align-items: center; gap: 10px; list-style: none; user-select: none;">
                    <span>{{ $icon }}</span> {{ $heading }}
                    <span style="margin-left: auto; opacity: .5;">+</span>
                </summary>
                <p style="padding: 0 20px 18px; font-size: 0.86rem; color: var(--muted); line-height: 1.8; margin: 0;">{{ $body }}</p>
            </details>
            @endforeach
        </div>
    </div>
</div>

{{-- ══════════════════════════════════════════════════════════
     REVIEWS SECTION
══════════════════════════════════════════════════════════ --}}
<div class="reviews-section">

    <div class="section-head-row">
        <div>
            <div class="section-eyebrow">Customer Feedback</div>
            <h2 class="section-title">Ratings & Reviews</h2>
        </div>
        @if(!$userReview && auth()->check())
            <a href="#write-review" class="btn-add" style="flex: none; padding: 12px 22px; font-size: 0.88rem; border-radius: 99px;">✏️ Write a Review</a>
        @elseif(!auth()->check())
            <a href="{{ route('login') }}" class="btn-add" style="flex: none; padding: 12px 22px; font-size: 0.88rem; border-radius: 99px;">Login to Review</a>
        @endif
    </div>

    {{-- Rating overview --}}
    @if($product->reviews->count())
    <div class="rating-overview">
        <div class="rating-big">
            <div class="num">{{ number_format($avgRating, 1) }}</div>
            <div class="max">out of 5</div>
            <div class="stars">
                @for($i = 1; $i <= 5; $i++)
                    @if($i <= round($avgRating))
                        <span class="star-filled">★</span>
                    @else
                        <span class="star-empty">★</span>
                    @endif
                @endfor
            </div>
            <div class="total">{{ $product->reviews->count() }} {{ Str::plural('review', $product->reviews->count()) }}</div>
        </div>
        <div class="rating-bars">
            @foreach($ratingDist as $star => $data)
                <div class="rating-bar-row">
                    <div class="rating-bar-label">{{ $star }}★</div>
                    <div class="rating-bar-track">
                        <div class="rating-bar-fill" style="width: {{ $data['percent'] }}%;"></div>
                    </div>
                    <div class="rating-bar-count">{{ $data['count'] }}</div>
                </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Write review form --}}
    @auth
        @if(!$userReview)
        <div class="review-form-wrap" id="write-review">
            <h3>✍️ Share Your Experience</h3>
            <form method="POST" action="{{ route('product.review', $product->slug) }}">
                @csrf
                <div class="form-field">
                    <label>Your Rating *</label>
                    <div class="star-picker" id="star-picker">
                        @for($i = 1; $i <= 5; $i++)
                            <button type="button" class="star-pick-btn" data-val="{{ $i }}" onclick="setRating({{ $i }})">☆</button>
                        @endfor
                        <input type="hidden" name="rating" id="rating-input" value="{{ old('rating', '') }}" required>
                    </div>
                    @error('rating')<p style="color:#ef4444; font-size:0.8rem; margin:4px 0 0;">{{ $message }}</p>@enderror
                </div>
                <div class="form-field">
                    <label for="review-title">Review Title</label>
                    <input type="text" id="review-title" name="title" placeholder="e.g. Great fabric quality!" value="{{ old('title') }}">
                </div>
                <div class="form-field">
                    <label for="review-body">Your Review *</label>
                    <textarea id="review-body" name="body" rows="4" placeholder="Tell others about your experience with this product…" required>{{ old('body') }}</textarea>
                    @error('body')<p style="color:#ef4444; font-size:0.8rem; margin:4px 0 0;">{{ $message }}</p>@enderror
                </div>
                <button type="submit" class="submit-review-btn">Submit Review →</button>
            </form>
        </div>
        @else
        <div style="background: rgba(34,197,94,0.08); border: 1px solid rgba(34,197,94,0.25); border-radius: 14px; padding: 16px 20px; margin-bottom: 24px; font-size: 0.88rem; color: #16a34a; font-weight: 600;">
            ✓ You have already reviewed this product. Thank you for your feedback!
        </div>
        @endif
    @else
        <div style="background: var(--surface-strong); border: 1px solid var(--line); border-radius: 14px; padding: 20px 24px; margin-bottom: 24px; text-align: center;">
            <p style="margin: 0 0 12px; font-size: 0.92rem;">Want to share your experience?</p>
            <a href="{{ route('login') }}" class="btn-add" style="display: inline-flex; padding: 11px 24px; font-size: 0.88rem; border-radius: 99px;">Login to Write a Review</a>
        </div>
    @endauth

    {{-- Review list --}}
    @forelse($product->reviews as $review)
        <div class="review-card">
            <div class="review-header">
                <div class="reviewer-info">
                    <div class="reviewer-avatar">{{ strtoupper(substr($review->user->name ?? 'U', 0, 1)) }}</div>
                    <div>
                        <div class="reviewer-name">{{ $review->user->name ?? 'Customer' }}</div>
                        <div class="review-date">{{ $review->created_at->format('d M Y') }}</div>
                    </div>
                </div>
                <div style="display: flex; align-items: center; gap: 10px;">
                    <div class="stars">
                        @for($i = 1; $i <= 5; $i++)
                            <span class="{{ $i <= $review->rating ? 'star-filled' : 'star-empty' }}">★</span>
                        @endfor
                    </div>
                    <span class="verified-badge">✓ Verified</span>
                </div>
            </div>
            @if($review->title)
                <div class="review-title">{{ $review->title }}</div>
            @endif
            <div class="review-body">{{ $review->body }}</div>
        </div>
    @empty
        <div style="text-align: center; padding: 48px 20px; background: var(--surface-strong); border: 1px solid var(--line); border-radius: 18px;">
            <span style="font-size: 2.5rem; display: block; margin-bottom: 14px;">📝</span>
            <p style="font-weight: 700; margin-bottom: 6px;">No reviews yet.</p>
            <p style="color: var(--muted); font-size: 0.88rem;">Be the first to share your experience with this product!</p>
        </div>
    @endforelse
</div>

{{-- ══════════════════════════════════════════════════════════
     RELATED PRODUCTS
══════════════════════════════════════════════════════════ --}}
@if($related->count())
<div style="margin-top: 60px;">
    <div class="section-eyebrow">You May Also Like</div>
    <h2 class="section-title" style="margin-bottom: 24px;">More from {{ $product->category->name ?? 'This Category' }}</h2>
    <div class="related-grid">
        @foreach($related as $rel)
            <a href="{{ route('product.show', $rel->slug) }}" class="rp-card">
                <div class="rp-img">
                    @if($rel->image_url)
                        <img src="{{ $rel->image_url }}" alt="{{ $rel->name }}" loading="lazy">
                    @else
                        <div style="width:100%;height:100%;display:grid;place-items:center;font-size:2rem;">👗</div>
                    @endif
                </div>
                <div class="rp-body">
                    <div class="rp-name">{{ $rel->name }}</div>
                    <div class="rp-price">₹{{ number_format($rel->price, 0) }}</div>
                </div>
            </a>
        @endforeach
    </div>
</div>
@endif

{{-- Star picker JS --}}
<script>
function setRating(val) {
    document.getElementById('rating-input').value = val;
    const btns = document.querySelectorAll('.star-pick-btn');
    btns.forEach((btn, idx) => {
        btn.textContent = idx < val ? '★' : '☆';
        btn.style.color  = idx < val ? '#f59e0b' : 'var(--muted)';
    });
}
// Hover effect
document.querySelectorAll('.star-pick-btn').forEach((btn, idx, arr) => {
    btn.addEventListener('mouseenter', () => {
        arr.forEach((b, i) => {
            b.textContent = i <= idx ? '★' : '☆';
            b.style.color  = i <= idx ? '#f59e0b' : 'var(--muted)';
        });
    });
    btn.addEventListener('mouseleave', () => {
        const current = parseInt(document.getElementById('rating-input').value) || 0;
        arr.forEach((b, i) => {
            b.textContent = i < current ? '★' : '☆';
            b.style.color  = i < current ? '#f59e0b' : 'var(--muted)';
        });
    });
});
// Details open/close indicator
document.querySelectorAll('details').forEach(d => {
    d.addEventListener('toggle', () => {
        const indicator = d.querySelector('summary span:last-child');
        if (indicator) indicator.textContent = d.open ? '−' : '+';
    });
});
</script>
@endsection
