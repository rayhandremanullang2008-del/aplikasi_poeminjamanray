@extends('layouts.app')

@section('content')
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;">
        <div>
            <h1 style="font-size:1.1rem;font-weight:600;margin-bottom:0.25rem;">Kelola Buku</h1>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary" style="padding:0.25rem 0.85rem;font-size:0.8rem;">
                ← Kembali ke Dashboard
            </a>
        </div>
        <a href="{{ route('admin.books.create') }}" class="btn btn-primary">Tambah Buku</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Kode</th>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Stok</th>
                <th style="width:150px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($books as $book)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $book->kode_buku }}</td>
                    <td>{{ $book->judul }}</td>
                    <td>{{ $book->penulis }}</td>
                    <td>{{ $book->stok }}</td>
                    <td>
                        <a href="{{ route('admin.books.edit', $book) }}" class="btn btn-secondary" style="padding:0.25rem 0.75rem;margin-right:0.25rem;">Edit</a>
                        <form action="{{ route('admin.books.destroy', $book) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" style="padding:0.25rem 0.75rem;" onclick="return confirm('Hapus buku ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Belum ada buku.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection

