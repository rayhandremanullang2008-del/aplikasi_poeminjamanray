@extends('layouts.app')

@section('content')
    <div class="two-column-auth">
        <div>
            <div class="auth-hero-title">Selamat datang di Perpustakaan SMK</div>
            <p class="auth-hero-subtitle">
                Kelola peminjaman dan pengembalian buku dengan mudah, baik untuk admin maupun siswa.
            </p>
            <ul style="margin-top:1rem;font-size:0.85rem;color:#4b5563;list-style:disc;padding-left:1.15rem;">
                <li>Admin dapat mengelola anggota, buku, dan transaksi.</li>
                <li>Siswa bisa meminjam dan mengembalikan buku secara online.</li>
            </ul>
        </div>

        <div>
            <h1 style="font-size:1.15rem;font-weight:600;margin-bottom:0.5rem;">Masuk ke akun</h1>
            <p style="font-size:0.85rem;color:#6b7280;margin-bottom:1rem;">
                Gunakan akun yang sudah terdaftar. Jika belum punya akun, daftar sebagai siswa.
            </p>

            <form action="{{ route('login.post') }}" method="POST" style="max-width:400px;">
                @csrf
                <div style="margin-bottom:0.75rem;">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
                </div>
                <div style="margin-bottom:0.75rem;">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <div style="margin-bottom:1rem;">
                    <label style="display:flex;align-items:center;font-size:0.85rem;color:#4b5563;">
                        <input type="checkbox" name="remember" style="width:auto;margin-right:0.4rem;">
                        Ingat saya di perangkat ini
                    </label>
                </div>
                <div style="display:flex;align-items:center;gap:0.5rem;">
                    <button type="submit" class="btn btn-primary">
                        Masuk
                        <span style="font-size:1rem;">→</span>
                    </button>
                    <a href="{{ route('register') }}" style="font-size:0.85rem;">
                        Belum punya akun? <span style="font-weight:500;">Daftar siswa</span>
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection

