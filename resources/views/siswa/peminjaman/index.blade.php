@extends('layouts.app')

@section('content')
    <h1 style="font-size:1.1rem;font-weight:600;margin-bottom:1rem;">Pinjam Buku</h1>

    <form action="{{ route('siswa.peminjaman.store') }}" method="POST" style="max-width:400px;margin-bottom:1.5rem;">
        @csrf
        <div style="margin-bottom:0.75rem;">
            <label for="book_id">Pilih Buku</label>
            <select id="book_id" name="book_id" required>
                <option value="">Pilih buku</option>
                @foreach ($books as $book)
                    <option value="{{ $book->id }}" @selected(old('book_id') == $book->id)>
                        {{ $book->judul }} - Stok: {{ $book->stok }}
                    </option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Pinjam</button>
        <a href="{{ route('siswa.dashboard') }}" class="btn btn-secondary" style="margin-left:0.5rem;">Kembali</a>
    </form>

    <p style="font-size:0.85rem;color:#6b7280;">
        Setelah berhasil meminjam, buku akan muncul pada riwayat di dashboard dan bisa dikembalikan dari sana.
    </p>
@endsection

