<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EchoMart Admin</title>
    <style>
        :root {
            --bg: #f6f1ea;
            --surface: rgba(255, 255, 255, 0.82);
            --surface-strong: #ffffff;
            --text: #1f1a17;
            --muted: #6d625b;
            --accent: #c85d2e;
            --line: rgba(31, 26, 23, 0.1);
        }
        body {
            margin: 0;
            font-family: Inter, sans-serif;
            background: var(--bg);
            color: var(--text);
            display: flex;
            min-height: 100vh;
        }
        a { color: inherit; text-decoration: none; }
        .sidebar {
            width: 250px;
            background: var(--surface-strong);
            border-right: 1px solid var(--line);
            padding: 24px;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        .sidebar h2 { margin: 0 0 16px; font-size: 1.2rem; }
        .sidebar a {
            padding: 10px 14px;
            border-radius: 8px;
            font-weight: 500;
        }
        .sidebar a:hover { background: var(--line); }
        .content {
            flex: 1;
            padding: 32px;
            overflow-y: auto;
        }
        .card {
            background: var(--surface-strong);
            padding: 24px;
            border-radius: 16px;
            border: 1px solid var(--line);
        }
        .btn {
            display: inline-block;
            padding: 8px 16px;
            background: var(--accent);
            color: white;
            border-radius: 8px;
            font-weight: bold;
            border: none;
            cursor: pointer;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 16px;
        }
        th, td {
            text-align: left;
            padding: 12px;
            border-bottom: 1px solid var(--line);
        }
        .form-group {
            margin-bottom: 16px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
        }
        .form-group input, .form-group textarea, .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid var(--line);
            border-radius: 8px;
            box-sizing: border-box;
        }
        .alert {
            padding: 12px;
            background: #d1fae5;
            color: #065f46;
            border-radius: 8px;
            margin-bottom: 16px;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>EchoMart Admin</h2>
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        <a href="{{ route('admin.orders.index') }}">Orders</a>
        <a href="{{ route('admin.categories.index') }}">Categories</a>
        <a href="{{ route('admin.products.index') }}">Products</a>
        <a href="{{ url('/') }}">View Store</a>
    </div>
    <div class="content">
        @if(session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif
        @yield('content')
    </div>
</body>
</html>
