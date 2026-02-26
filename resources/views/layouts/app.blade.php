<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Perpustakaan SMK' }}</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600" rel="stylesheet" />
        <style>
            body {
                font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
                background: radial-gradient(circle at top left, #eff6ff, #eef2ff 30%, #f9fafb 60%, #f3f4f6);
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
            }
            .container {
                max-width: 1100px;
                width: 100%;
                margin: 0 auto;
                padding: 1.5rem;
            }
            header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 1.5rem;
            }
            .brand-title {
                font-weight: 700;
                color: #111827;
                letter-spacing: 0.04em;
                font-size: 0.95rem;
                text-transform: uppercase;
            }
            .brand-subtitle {
                font-size: 0.8rem;
                color: #6b7280;
            }
            .card {
                background: white;
                border-radius: 1.25rem;
                padding: 2rem 2.25rem;
                box-shadow:
                    0 24px 60px rgba(15, 23, 42, 0.16),
                    0 0 0 1px rgba(148, 163, 184, 0.15);
            }
            .btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                padding: 0.55rem 1.2rem;
                border-radius: 999px;
                font-size: 0.9rem;
                text-decoration: none;
                border: none;
                cursor: pointer;
                transition: all 0.15s ease-out;
                gap: 0.4rem;
            }
            .btn-primary {
                background: linear-gradient(135deg, #2563eb, #7c3aed);
                color: white;
                box-shadow: 0 12px 30px rgba(37, 99, 235, 0.35);
            }
            .btn-primary:hover {
                transform: translateY(-1px);
                box-shadow: 0 16px 40px rgba(37, 99, 235, 0.45);
            }
            .btn-secondary {
                background: #e5e7eb;
                color: #111827;
            }
            .btn-secondary:hover {
                background: #d1d5db;
            }
            .btn-danger {
                background: #ef4444;
                color: white;
            }
            table {
                width: 100%;
                border-collapse: collapse;
                font-size: 0.9rem;
            }
            th, td {
                border-bottom: 1px solid #e5e7eb;
                padding: 0.5rem 0.75rem;
                text-align: left;
            }
            th {
                background: #f9fafb;
                font-weight: 600;
            }
            .badge {
                padding: 0.15rem 0.6rem;
                border-radius: 999px;
                font-size: 0.7rem;
            }
            .badge-success { background: #dcfce7; color: #166534; }
            .badge-warning { background: #fef3c7; color: #92400e; }
            .alert {
                padding: 0.75rem 1rem;
                border-radius: 0.75rem;
                margin-bottom: 1rem;
                font-size: 0.85rem;
            }
            .alert-success { background: #ecfdf3; color: #166534; }
            .alert-error { background: #fef2f2; color: #b91c1c; }
            input, select {
                border-radius: 0.7rem;
                border: 1px solid #d1d5db;
                padding: 0.55rem 0.8rem;
                width: 100%;
                font-size: 0.9rem;
                transition: border-color 0.12s ease-out, box-shadow 0.12s ease-out;
            }
            input:focus, select:focus {
                outline: none;
                border-color: #4f46e5;
                box-shadow: 0 0 0 1px rgba(79, 70, 229, 0.3), 0 0 0 4px rgba(129, 140, 248, 0.25);
            }
            label {
                font-size: 0.85rem;
                color: #4b5563;
                margin-bottom: 0.25rem;
                display: block;
            }
            .grid { display: grid; gap: 1rem; }
            .grid-3 { grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); }
            .stat-card {
                padding: 1rem 1.25rem;
                border-radius: 0.9rem;
                background: linear-gradient(to bottom right, #eff6ff, #f5f3ff);
                border: 1px solid #e5e7eb;
            }
            .stat-label {
                font-size: 0.8rem;
                color: #6b7280;
                text-transform: uppercase;
                letter-spacing: 0.04em;
                margin-bottom: 0.25rem;
            }
            .stat-value {
                font-size: 1.5rem;
                font-weight: 600;
                color: #111827;
            }
            .two-column-auth {
                display: grid;
                grid-template-columns: minmax(0, 1.1fr) minmax(0, 1fr);
                gap: 2.25rem;
                align-items: center;
            }
            .auth-hero-title {
                font-size: 1.75rem;
                font-weight: 650;
                color: #111827;
                margin-bottom: 0.5rem;
            }
            .auth-hero-subtitle {
                font-size: 0.9rem;
                color: #6b7280;
            }
            @media (max-width: 768px) {
                body {
                    align-items: flex-start;
                }
                .container {
                    padding: 1rem;
                }
                .card {
                    padding: 1.5rem 1.25rem;
                }
                .two-column-auth {
                    grid-template-columns: minmax(0, 1fr);
                    gap: 1.75rem;
                }
                header {
                    flex-direction: column;
                    align-items: flex-start;
                    gap: 0.5rem;
                }
            }
        </style>
    @endif
</head>
<body>
    <div class="container">
        <header>
            <div>
                <div style="font-weight:600;color:#111827;">Perpustakaan SMK</div>
                <div style="font-size:0.8rem;color:#6b7280;">Sistem Peminjaman Buku</div>
            </div>
            <div>
                @auth
                    <span style="font-size:0.85rem;color:#4b5563;margin-right:1rem;">
                        {{ auth()->user()->name }} ({{ auth()->user()->role }})
                    </span>
                    <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-secondary">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-secondary">Login</a>
                @endauth
            </div>
        </header>

        <main class="card">
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error">
                    <ul style="margin:0; padding-left:1rem;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>

