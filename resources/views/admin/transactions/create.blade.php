@extends('layouts.app')

@section('content')
    <h1 style="font-size:1.1rem;font-weight:600;margin-bottom:1rem;">Tambah Transaksi Peminjaman</h1>

    <form action="{{ route('admin.transactions.store') }}" method="POST" style="max-width:500px;">
        @csrf
        <div style="margin-bottom:0.75rem;">
            <label for="user_id">Anggota</label>
            <select id="user_id" name="user_id" required>
                <option value="">Pilih anggota</option>
                @foreach ($anggota as $a)
                    <option value="{{ $a->id }}" @selected(old('user_id') == $a->id)>{{ $a->name }} ({{ $a->email }})</option>
                @endforeach
            </select>
        </div>
        <div style="margin-bottom:0.75rem;">
            <label for="book_id">Buku</label>
            <select id="book_id" name="book_id" required>
                <option value="">Pilih buku</option>
                @foreach ($books as $b)
                    <option value="{{ $b->id }}" @selected(old('book_id') == $b->id)>
                        {{ $b->judul }} - Stok: {{ $b->stok }}
                    </option>
                @endforeach
            </select>
        </div>
        <div style="margin-bottom:1rem;">
            <label for="tanggal_pinjam">Tanggal Pinjam</label>
            <input type="date" id="tanggal_pinjam" name="tanggal_pinjam" value="{{ old('tanggal_pinjam', now()->toDateString()) }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.transactions.index') }}" class="btn btn-secondary" style="margin-left:0.5rem;">Batal</a>
    </form>
@endsection

