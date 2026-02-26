@extends('layouts.app')

@section('content')
    <h1 style="font-size:1.25rem;font-weight:600;margin-bottom:0.75rem;">Dashboard Admin</h1>
    <p style="font-size:0.85rem;color:#6b7280;margin-bottom:1.25rem;">
        Ringkasan aktivitas perpustakaan hari ini dan pintasan ke modul utama.
    </p>

    <div class="grid" style="grid-template-columns: minmax(0, 1.3fr) minmax(0, 1fr); gap:1.5rem; margin-bottom:0.5rem;">
        <div>
            <div class="grid grid-3" style="margin-bottom:1.25rem;">
                <div class="stat-card">
                    <div class="stat-label">Total Anggota</div>
                    <div class="stat-value">{{ $totalAnggota }}</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Total Buku</div>
                    <div class="stat-value">{{ $totalBuku }}</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Total Transaksi</div>
                    <div class="stat-value">{{ $totalTransaksi }}</div>
                </div>
            </div>

            <div style="margin-bottom:0.75rem;display:flex;flex-wrap:wrap;gap:0.5rem;">
                <a href="{{ route('admin.anggota.index') }}" class="btn btn-secondary">Kelola Anggota</a>
                <a href="{{ route('admin.books.index') }}" class="btn btn-secondary">Kelola Buku</a>
                <a href="{{ route('admin.transactions.index') }}" class="btn btn-secondary">Kelola Transaksi</a>
            </div>

            <div style="margin-top:1rem;">
                <h2 style="font-size:0.95rem;font-weight:600;margin-bottom:0.5rem;">Transaksi Terbaru</h2>
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Anggota</th>
                            <th>Buku</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentTransactions as $trx)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $trx->user->name ?? '-' }}</td>
                                <td>{{ $trx->book->judul ?? '-' }}</td>
                                <td>
                                    @if ($trx->status === 'dipinjam')
                                        <span class="badge badge-warning">Dipinjam</span>
                                    @else
                                        <span class="badge badge-success">Dikembalikan</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">Belum ada transaksi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div>
            <div class="stat-card" style="margin-bottom:1rem;">
                <div class="stat-label">Info Sistem</div>
                <p style="font-size:0.85rem;color:#4b5563;margin:0;">
                    Gunakan dashboard ini untuk memantau aktivitas perpustakaan. Menu di samping kiri memudahkan akses cepat ke data anggota, buku, dan transaksi.
                </p>
            </div>

            <div class="card" style="padding:1rem 1.1rem;border-radius:0.9rem;background:#f9fafb;border:1px dashed #e5e7eb;box-shadow:none;">
                <h2 style="font-size:0.9rem;font-weight:600;margin-bottom:0.5rem;">Buku Terbaru</h2>
                <ul style="list-style:none;margin:0;padding:0;font-size:0.85rem;color:#374151;">
                    @forelse ($recentBooks as $book)
                        <li style="padding:0.25rem 0;">
                            <strong>{{ $book->judul }}</strong>
                            @if ($book->penulis)
                                <span style="color:#6b7280;">&mdash; {{ $book->penulis }}</span>
                            @endif
                        </li>
                    @empty
                        <li>Belum ada data buku yang ditambahkan.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
@endsection

