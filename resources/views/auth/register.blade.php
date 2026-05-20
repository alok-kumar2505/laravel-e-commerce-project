@extends('layouts.storefront', ['title' => 'EchoMart | Signup'])

@section('content')
    <section class="auth-shell">
        <div class="panel form-card">
            <span class="eyebrow">Create account</span>
            <h1 style="font-size: clamp(2.2rem, 4vw, 4rem); margin-top: 16px;">Signup to start saving carts and checkout faster.</h1>
            <p class="lead">This creates a real user record so you can use login/logout and extend into a full customer experience later.</p>

            @if ($errors->any())
                <div class="error-list">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="/register" class="stack">
                @csrf
                <div class="field-grid">
                    <div class="field">
                        <label for="name">Full name</label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus>
                    </div>

                    <div class="field">
                        <label for="email">Email address</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required>
                    </div>

                    <div class="field">
                        <label for="password">Password</label>
                        <input id="password" name="password" type="password" required>
                    </div>

                    <div class="field">
                        <label for="password_confirmation">Confirm password</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required>
                    </div>
                </div>

                <div class="actions">
                    <button class="cta" type="submit">Create account</button>
                    <a class="ghost" href="/login">I already have an account</a>
                </div>
            </form>
        </div>

        <aside class="panel summary-card">
            <span class="label">What you get</span>
            <h2 style="margin-top: 16px;">A clean base for a real ecommerce account flow.</h2>
            <ul class="feature-list" style="margin-top: 18px;">
                <li>Database-backed user signup with validation and hashed passwords.</li>
                <li>Immediate login redirect into the storefront after registration.</li>
                <li>Works with the cart so a signed-in customer can keep shopping.</li>
            </ul>
        </aside>
    </section>
@endsection