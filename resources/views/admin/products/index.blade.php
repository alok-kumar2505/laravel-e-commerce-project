@extends('layouts.admin')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <h1 style="margin: 0;">Products</h1>
        <a href="{{ route('admin.products.create') }}" class="btn">+ Add Product</a>
    </div>

    @if(session('success'))
        <div style="background: rgba(34,197,94,0.12); border: 1px solid rgba(34,197,94,0.3); color: #16a34a;
                    padding: 14px 20px; border-radius: 10px; font-weight: 600; margin-bottom: 20px;">
            ✓ {{ session('success') }}
        </div>
    @endif

    <div class="card">
        @if($products->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th style="text-align:center;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                        <tr>
                            <td>
                                @if($product->image_url)
                                    <img src="{{ $product->image_url }}"
                                         alt="{{ $product->name }}"
                                         style="width:54px; height:54px; object-fit:cover; border-radius:10px; border:1px solid var(--border);">
                                @else
                                    <div style="width:54px; height:54px; background:var(--surface); border-radius:10px;
                                                display:grid; place-items:center; border:1px solid var(--border);">
                                        <span style="font-size:1.4rem;">👗</span>
                                    </div>
                                @endif
                            </td>
                            <td style="font-weight:600; max-width:220px;">{{ $product->name }}</td>
                            <td>
                                <span style="background:rgba(59,130,246,0.1); color:#3b82f6;
                                             padding:3px 10px; border-radius:99px; font-size:0.78rem; font-weight:700;">
                                    {{ $product->category->name ?? '—' }}
                                </span>
                            </td>
                            <td style="font-weight:800;">₹{{ number_format($product->price, 2) }}</td>
                            <td style="text-align:center;">
                                <div style="display:flex; gap:8px; justify-content:center; align-items:center;">
                                    {{-- Edit --}}
                                    <a href="{{ route('admin.products.edit', $product) }}"
                                       style="padding:6px 14px; border-radius:8px; background:rgba(59,130,246,0.12);
                                              color:#3b82f6; font-size:0.8rem; font-weight:700; text-decoration:none;
                                              border:1px solid rgba(59,130,246,0.25);">
                                        ✏️ Edit
                                    </a>

                                    {{-- Delete trigger (NOT a form — just a button) --}}
                                    <button type="button"
                                            onclick="openDeleteModal({{ $product->id }}, '{{ addslashes($product->name) }}')"
                                            style="padding:6px 14px; border-radius:8px; background:rgba(239,68,68,0.12);
                                                   color:#ef4444; font-size:0.8rem; font-weight:700;
                                                   border:1px solid rgba(239,68,68,0.25); cursor:pointer;">
                                        🗑 Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div style="text-align:center; padding:48px 20px;">
                <span style="font-size:2.5rem; display:block; margin-bottom:14px;">👗</span>
                <p style="font-weight:700; font-size:1rem; margin-bottom:8px;">No products yet.</p>
                <a href="{{ route('admin.products.create') }}" class="btn" style="display:inline-block;">+ Add your first product</a>
            </div>
        @endif
    </div>

    {{-- ── Hidden delete form (lives OUTSIDE the table) ─────────────────── --}}
    <form id="delete-form" method="POST" action="" style="display:none;">
        @csrf
        @method('DELETE')
    </form>

    {{-- ── Custom Confirm Modal ─────────────────────────────────────────── --}}
    <div id="delete-modal"
         style="display:none; position:fixed; inset:0; z-index:9999;
                background:rgba(0,0,0,0.55); backdrop-filter:blur(4px);
                align-items:center; justify-content:center;">
        <div style="background:var(--card, #1e293b); border:1px solid var(--border, #334155);
                    border-radius:20px; padding:36px 32px; max-width:420px; width:90%;
                    box-shadow:0 32px 80px rgba(0,0,0,0.5); text-align:center;
                    animation: modalPop .2s ease;">
            <div style="font-size:2.8rem; margin-bottom:16px;">🗑️</div>
            <h3 style="margin:0 0 8px; font-size:1.2rem; font-weight:900;">Delete Product?</h3>
            <p id="delete-modal-name"
               style="color:var(--muted,#94a3b8); margin:0 0 28px; font-size:0.9rem; line-height:1.6;">
            </p>
            <div style="display:flex; gap:12px; justify-content:center;">
                <button type="button" onclick="closeDeleteModal()"
                        style="flex:1; padding:12px 20px; border-radius:12px; font-weight:700;
                               background:var(--surface,#0f172a); border:1px solid var(--border,#334155);
                               color:var(--text,#e2e8f0); cursor:pointer; font-size:0.9rem;">
                    Cancel
                </button>
                <button type="button" onclick="confirmDelete()"
                        style="flex:1; padding:12px 20px; border-radius:12px; font-weight:700;
                               background:linear-gradient(135deg,#ef4444,#dc2626);
                               color:#fff; border:none; cursor:pointer; font-size:0.9rem;">
                    Yes, Delete
                </button>
            </div>
        </div>
    </div>

    <style>
        @keyframes modalPop {
            from { transform: scale(0.92); opacity: 0; }
            to   { transform: scale(1);    opacity: 1; }
        }
    </style>

    <script>
        function openDeleteModal(id, name) {
            // Set the form action to the correct delete URL
            document.getElementById('delete-form').action =
                '/admin/products/' + id;

            // Show product name in the modal
            document.getElementById('delete-modal-name').textContent =
                'Are you sure you want to delete "' + name + '"? This action cannot be undone.';

            // Show the modal
            document.getElementById('delete-modal').style.display = 'flex';
        }

        function closeDeleteModal() {
            document.getElementById('delete-modal').style.display = 'none';
        }

        function confirmDelete() {
            document.getElementById('delete-form').submit();
        }

        // Close modal when clicking the backdrop
        document.getElementById('delete-modal').addEventListener('click', function(e) {
            if (e.target === this) closeDeleteModal();
        });

        // Close on Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeDeleteModal();
        });
    </script>
@endsection
