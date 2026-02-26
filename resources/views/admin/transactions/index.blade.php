@extends('layouts.app')

@section('content')
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;">
        <div>
            <h1 style="font-size:1.1rem;font-weight:600;margin-bottom:0.25rem;">Kelola Transaksi</h1>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary" style="padding:0.25rem 0.85rem;font-size:0.8rem;">
                ← Kembali ke Dashboard
            </a>
        </div>
        <a href="{{ route('admin.transactions.create') }}" class="btn btn-primary">Tambah Transaksi</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Anggota</th>
                <th>Buku</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
                <th style="width:150px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transactions as $trx)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $trx->user->name ?? '-' }}</td>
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
                        <a href="{{ route('admin.transactions.edit', $trx) }}" class="btn btn-secondary" style="padding:0.25rem 0.75rem;margin-right:0.25rem;">Edit</a>
                        <form action="{{ route('admin.transactions.destroy', $trx) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" style="padding:0.25rem 0.75rem;" onclick="return confirm('Hapus transaksi ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Belum ada transaksi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection

