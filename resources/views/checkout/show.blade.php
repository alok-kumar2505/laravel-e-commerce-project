@extends('layouts.storefront', ['title' => 'EchoMart | Checkout'])

@section('content')
<style>
    .checkout-shell {
        display: grid;
        grid-template-columns: 1fr 420px;
        gap: 28px;
        align-items: start;
        max-width: 1100px;
        margin: 0 auto;
        padding: 36px 24px 60px;
    }
    @media (max-width: 860px) {
        .checkout-shell { grid-template-columns: 1fr; }
    }

    .checkout-form-card {
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: 16px;
        padding: 36px;
    }

    .form-group {
        margin-bottom: 20px;
    }
    .form-group label {
        display: block;
        font-size: 0.85rem;
        font-weight: 600;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: var(--muted);
        margin-bottom: 8px;
    }
    .form-group input,
    .form-group textarea {
        width: 100%;
        background: var(--bg);
        border: 1px solid var(--line);
        border-radius: 10px;
        padding: 13px 16px;
        font-size: 1rem;
        color: var(--fg);
        font-family: inherit;
        transition: border-color 0.2s, box-shadow 0.2s;
        box-sizing: border-box;
    }
    .form-group input:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: var(--accent);
        box-shadow: 0 0 0 3px color-mix(in srgb, var(--accent) 15%, transparent);
    }
    .form-group textarea {
        resize: vertical;
        min-height: 90px;
    }
    .form-group .error-msg {
        color: #ef4444;
        font-size: 0.82rem;
        margin-top: 5px;
    }

    .payment-option {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 16px 18px;
        border: 2px solid var(--line);
        border-radius: 12px;
        margin-bottom: 12px;
        cursor: pointer;
        transition: border-color 0.2s, background 0.2s;
        background: var(--bg);
    }
    .payment-option:hover { border-color: var(--accent); }
    .payment-option input[type="radio"] {
        width: 20px; height: 20px;
        accent-color: var(--accent);
        flex-shrink: 0;
    }
    .payment-option input[type="radio"]:checked ~ .payment-label {
        color: var(--fg);
    }
    .payment-option.selected {
        border-color: var(--accent);
        background: color-mix(in srgb, var(--accent) 6%, var(--bg));
    }
    .payment-label { flex: 1; }
    .payment-label strong { display: block; font-size: 1rem; }
    .payment-label small { color: var(--muted); font-size: 0.83rem; }

    .pay-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, #072654 0%, #1a56a8 100%);
        color: #fff;
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        padding: 3px 9px;
        border-radius: 6px;
    }

    .summary-card {
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: 16px;
        padding: 28px;
        position: sticky;
        top: 100px;
    }
    .summary-line {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 0;
        border-bottom: 1px solid var(--line);
        font-size: 0.95rem;
    }
    .summary-line:last-child { border-bottom: none; }
    .summary-line .total { font-size: 1.3rem; font-weight: 700; color: var(--accent); }

    .item-row {
        display: flex;
        justify-content: space-between;
        padding: 8px 0;
        font-size: 0.88rem;
        border-bottom: 1px solid var(--line);
    }
    .item-row:last-child { border-bottom: none; }
    .item-name { color: var(--fg); font-weight: 500; }
    .item-qty  { color: var(--muted); margin-left: 4px; }
    .item-price { color: var(--muted); white-space: nowrap; }

    .section-title {
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: var(--muted);
        margin-bottom: 16px;
        margin-top: 28px;
    }
    .section-title:first-child { margin-top: 0; }

    /* Razorpay button */
    #rzp-btn {
        width: 100%;
        background: linear-gradient(135deg, #072654 0%, #1a56a8 100%);
        color: #fff;
        border: none;
        border-radius: 12px;
        padding: 16px 24px;
        font-size: 1.05rem;
        font-weight: 700;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        transition: opacity 0.2s, transform 0.1s;
        margin-top: 20px;
        letter-spacing: 0.02em;
    }
    #rzp-btn:hover { opacity: 0.88; }
    #rzp-btn:active { transform: scale(0.98); }
    #rzp-btn:disabled { opacity: 0.5; cursor: not-allowed; }

    .cod-btn {
        width: 100%;
        background: var(--accent);
        color: #fff;
        border: none;
        border-radius: 12px;
        padding: 16px 24px;
        font-size: 1.05rem;
        font-weight: 700;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        transition: opacity 0.2s, transform 0.1s;
        margin-top: 20px;
        letter-spacing: 0.02em;
    }
    .cod-btn:hover { opacity: 0.88; }
    .cod-btn:active { transform: scale(0.98); }

    .lock-notice {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.82rem;
        color: var(--muted);
        margin-top: 14px;
        justify-content: center;
    }

    #rzp-panel { display: none; }
    #cod-panel { display: none; }
</style>

<div class="checkout-shell">

    {{-- ── Left: Address + Payment ── --}}
    <div class="checkout-form-card">
        <span class="eyebrow">Secure checkout</span>
        <h1 style="font-size: clamp(1.6rem, 3vw, 2.4rem); margin-top: 12px;">Complete your order</h1>

        @if ($errors->any())
            <div style="background: #fee2e2; border: 1px solid #fca5a5; border-radius: 10px; padding: 14px 18px; margin: 18px 0; color: #b91c1c; font-size: 0.9rem;">
                <strong>Please fix the following errors:</strong>
                <ul style="margin: 8px 0 0 16px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Shipping Address --}}
        <p class="section-title">📦 Shipping Information</p>

        <div class="form-group">
            <label for="shipping_name">Full Name</label>
            <input id="shipping_name" type="text" name="shipping_name" placeholder="Alok Kumar"
                   value="{{ old('shipping_name', auth()->user()->name ?? '') }}" autocomplete="name">
        </div>
        <div class="form-group">
            <label for="shipping_phone">Phone Number</label>
            <input id="shipping_phone" type="tel" name="shipping_phone" placeholder="+91 98765 43210"
                   value="{{ old('shipping_phone') }}" autocomplete="tel">
        </div>
        <div class="form-group">
            <label for="shipping_address">Delivery Address</label>
            <textarea id="shipping_address" name="shipping_address" placeholder="House/Flat No., Street, City, State, PIN">{{ old('shipping_address') }}</textarea>
        </div>

        {{-- Payment Method --}}
        <p class="section-title" style="margin-top: 32px;">💳 Payment Method</p>

        <label class="payment-option" id="opt-razorpay" onclick="selectPayment('razorpay')">
            <input type="radio" name="payment_method" id="pm-razorpay" value="razorpay">
            <div class="payment-label">
                <strong>Pay Online <span class="pay-badge">Razorpay</span></strong>
                <small>UPI, Cards, Netbanking, Wallets — instant confirmation</small>
            </div>
        </label>

        <label class="payment-option" id="opt-cod" onclick="selectPayment('cod')">
            <input type="radio" name="payment_method" id="pm-cod" value="cod">
            <div class="payment-label">
                <strong>Cash on Delivery</strong>
                <small>Pay when your order arrives at your door</small>
            </div>
        </label>

        {{-- Razorpay action --}}
        <div id="rzp-panel">
            <button id="rzp-btn" type="button" onclick="launchRazorpay()">
                <svg width="22" height="22" fill="none" viewBox="0 0 24 24"><path fill="#fff" d="M12 2a10 10 0 1 0 0 20A10 10 0 0 0 12 2Zm.92 14.62-3.54-3.54 1.42-1.41 2.12 2.12 4.24-4.24 1.42 1.41-5.66 5.66Z"/></svg>
                Pay ₹{{ number_format($subtotal, 2) }} Securely
            </button>
        </div>

        {{-- COD action --}}
        <div id="cod-panel">
            <form id="cod-form" method="POST" action="{{ route('checkout.cod') }}">
                @csrf
                <input type="hidden" name="shipping_name"    id="cod-name">
                <input type="hidden" name="shipping_phone"   id="cod-phone">
                <input type="hidden" name="shipping_address" id="cod-address">
                <button class="cod-btn" type="submit">
                    <svg width="20" height="20" fill="none" viewBox="0 0 24 24"><path fill="#fff" d="M9 12l2 2 4-4m5 2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                    Place COD Order
                </button>
            </form>
        </div>

        <div class="lock-notice">
            <svg width="14" height="14" fill="none" viewBox="0 0 24 24"><path fill="currentColor" d="M12 1a5 5 0 0 0-5 5v2H5a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V10a2 2 0 0 0-2-2h-2V6a5 5 0 0 0-5-5Zm0 2a3 3 0 0 1 3 3v2H9V6a3 3 0 0 1 3-3Zm0 9a2 2 0 1 1 0 4 2 2 0 0 1 0-4Z"/></svg>
            256-bit SSL Encrypted · Powered by Razorpay
        </div>
    </div>

    {{-- ── Right: Order Summary ── --}}
    <aside class="summary-card">
        <span style="font-size: 0.78rem; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: var(--muted);">Order Summary</span>

        <div style="margin-top: 20px;">
            @foreach ($cartItems as $item)
                <div class="item-row">
                    <span class="item-name">{{ $item['name'] }}<span class="item-qty">× {{ $item['quantity'] }}</span></span>
                    <span class="item-price">₹{{ number_format($item['price'] * $item['quantity'], 2) }}</span>
                </div>
            @endforeach
        </div>

        <div style="margin-top: 20px;">
            <div class="summary-line">
                <span>Subtotal</span>
                <span>₹{{ number_format($subtotal, 2) }}</span>
            </div>
            <div class="summary-line">
                <span>Shipping</span>
                <span style="color: #22c55e; font-weight: 600;">Free</span>
            </div>
            <div class="summary-line">
                <span style="font-weight: 700;">Total</span>
                <span class="total">₹{{ number_format($subtotal, 2) }}</span>
            </div>
        </div>

        <div style="margin-top: 24px; padding: 14px; background: color-mix(in srgb, var(--accent) 8%, var(--bg)); border-radius: 10px; font-size: 0.83rem; color: var(--muted); line-height: 1.5;">
            🛡️ Your payment is secured with industry-standard encryption. We never store card details.
        </div>
    </aside>
</div>

{{-- Hidden Razorpay verify form --}}
<form id="razorpay-verify-form" method="POST" action="{{ route('checkout.razorpay.verify') }}" style="display:none;">
    @csrf
    <input type="hidden" name="razorpay_order_id"   id="rzp_order_id">
    <input type="hidden" name="razorpay_payment_id" id="rzp_payment_id">
    <input type="hidden" name="razorpay_signature"  id="rzp_signature">
</form>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
let selectedMethod = null;

function selectPayment(method) {
    selectedMethod = method;
    document.querySelectorAll('.payment-option').forEach(el => el.classList.remove('selected'));
    document.getElementById('opt-' + method).classList.add('selected');
    document.getElementById('rzp-panel').style.display = method === 'razorpay' ? 'block' : 'none';
    document.getElementById('cod-panel').style.display = method === 'cod'      ? 'block' : 'none';
}

function getShippingFields() {
    return {
        shipping_name:    document.getElementById('shipping_name').value.trim(),
        shipping_phone:   document.getElementById('shipping_phone').value.trim(),
        shipping_address: document.getElementById('shipping_address').value.trim(),
    };
}

function validateShipping() {
    const { shipping_name, shipping_phone, shipping_address } = getShippingFields();
    if (!shipping_name)    { alert('Please enter your full name.');         return false; }
    if (!shipping_phone)   { alert('Please enter your phone number.');      return false; }
    if (!shipping_address) { alert('Please enter your delivery address.');  return false; }
    return true;
}

async function launchRazorpay() {
    if (!validateShipping()) return;

    const btn = document.getElementById('rzp-btn');
    btn.disabled = true;
    btn.textContent = 'Creating order…';

    const fields = getShippingFields();
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    try {
        const res = await fetch('{{ route('checkout.razorpay.create') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            body: JSON.stringify(fields),
        });

        if (!res.ok) {
            const err = await res.json();
            alert('Error: ' + (err.message || 'Could not create order. Please try again.'));
            btn.disabled = false;
            btn.textContent = 'Pay ₹{{ number_format($subtotal, 2) }} Securely';
            return;
        }

        const data = await res.json();

        const options = {
            key:         data.key,
            amount:      data.amount,
            currency:    data.currency,
            order_id:    data.razorpay_order_id,
            name:        'EchoMart',
            description: 'Order Payment',
            prefill: {
                name:    data.name,
                email:   data.email,
                contact: data.contact,
            },
            theme: { color: '#7c3aed' },
            handler: function (response) {
                // Signature verification via server
                document.getElementById('rzp_order_id').value   = response.razorpay_order_id;
                document.getElementById('rzp_payment_id').value = response.razorpay_payment_id;
                document.getElementById('rzp_signature').value  = response.razorpay_signature;
                document.getElementById('razorpay-verify-form').submit();
            },
            modal: {
                ondismiss: function () {
                    btn.disabled = false;
                    btn.innerHTML = `<svg width="22" height="22" fill="none" viewBox="0 0 24 24"><path fill="#fff" d="M12 2a10 10 0 1 0 0 20A10 10 0 0 0 12 2Zm.92 14.62-3.54-3.54 1.42-1.41 2.12 2.12 4.24-4.24 1.42 1.41-5.66 5.66Z"/></svg> Pay ₹{{ number_format($subtotal, 2) }} Securely`;
                }
            }
        };

        const rzp = new Razorpay(options);
        rzp.open();

    } catch (e) {
        alert('Network error. Please try again.');
        btn.disabled = false;
        btn.textContent = 'Pay ₹{{ number_format($subtotal, 2) }} Securely';
    }
}

// COD: copy shipping fields into hidden form before submit
document.getElementById('cod-form').addEventListener('submit', function(e) {
    if (!validateShipping()) { e.preventDefault(); return; }
    const f = getShippingFields();
    document.getElementById('cod-name').value    = f.shipping_name;
    document.getElementById('cod-phone').value   = f.shipping_phone;
    document.getElementById('cod-address').value = f.shipping_address;
});
</script>
@endsection
