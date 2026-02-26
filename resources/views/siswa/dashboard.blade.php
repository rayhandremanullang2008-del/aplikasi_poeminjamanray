@extends('layouts.app')

@section('content')
    <h1 style="font-size:1.25rem;font-weight:600;margin-bottom:0.5rem;">Dashboard Siswa</h1>
    <p style="font-size:0.9rem;color:#4b5563;margin-bottom:1rem;">
        Selamat datang, {{ $user->name }}. Berikut riwayat peminjaman bukumu.
    </p>

    <div style="margin-bottom:1rem;">
        <a href="{{ route('siswa.peminjaman.index') }}" class="btn btn-primary">Pinjam Buku</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Buku</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
                <th style="width:130px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transaksi as $trx)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $trx->book->judul ?? '-' }}</td>
                    <td>{{ $trx->tanggal_pinjam }}</td>
                    <td>{{ $trx->tanggal_kembali ?? '-' }}</td>
                    <td>
                        @if ($trx->status === 'dipinjam')
                            <span class="badge badge-warning">Dipinjam</span>
                        @else
                            <span class="badge badge-success">Dikembalikan</span>
                        @endif
                    </td>
                    <td>
                        @if ($trx->status === 'dipinjam')
                            <form action="{{ route('siswa.pengembalian', $trx) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-secondary" style="padding:0.25rem 0.75rem;">Kembalikan</button>
                            </form>
                        @else
                            -
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Belum ada peminjaman.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection

