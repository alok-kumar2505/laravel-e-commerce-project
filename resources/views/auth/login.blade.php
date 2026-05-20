@extends('layouts.storefront', ['title' => 'EchoMart | Login'])

@section('content')
    <section class="auth-shell">
        <div class="panel form-card">
            <span class="eyebrow">Welcome back</span>
            <h1 style="font-size: clamp(2.2rem, 4vw, 4rem); margin-top: 16px;">Login to manage your cart and orders.</h1>
            <p class="lead">Use your account to save details, move faster through checkout, and continue browsing where you left off.</p>

            @if ($errors->any())
                <div class="error-list">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="/login" class="stack">
                @csrf
                <div class="field">
                    <label for="email">Email address</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus>
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" required>
                </div>

                <div class="field" style="display:flex; align-items:center; gap:10px;">
                    <input id="remember" name="remember" type="checkbox" value="1" style="width:18px; height:18px; accent-color: var(--accent);">
                    <label for="remember" style="margin:0; font-weight:600; color: var(--muted);">Remember me</label>
                </div>

                <div class="actions">
                    <button class="cta" type="submit">Login</button>
                    <a class="ghost" href="/register">Create account</a>
                </div>
            </form>
        </div>

        <aside class="panel summary-card">
            <span class="label">Store access</span>
            <h2 style="margin-top: 16px;">One account, faster shopping.</h2>
            <p class="copy">After login you can keep items in your session cart and continue to checkout without losing your selections.</p>

            <div class="notice">
                <strong style="display:block; margin-bottom: 6px;">New here?</strong>
                <span class="muted">Use the signup page to create a user record in the database.</span>
            </div>
        </aside>
    </section>
@endsection