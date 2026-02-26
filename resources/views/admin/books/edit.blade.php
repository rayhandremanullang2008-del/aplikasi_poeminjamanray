@extends('layouts.app')

@section('content')
    <h1 style="font-size:1.1rem;font-weight:600;margin-bottom:1rem;">Edit Buku</h1>

    <form action="{{ route('admin.books.update', $book) }}" method="POST" style="max-width:500px;">
        @csrf
        @method('PUT')
        <div style="margin-bottom:0.75rem;">
            <label for="kode_buku">Kode Buku</label>
            <input type="text" id="kode_buku" name="kode_buku" value="{{ old('kode_buku', $book->kode_buku) }}" required>
        </div>
        <div style="margin-bottom:0.75rem;">
            <label for="judul">Judul</label>
            <input type="text" id="judul" name="judul" value="{{ old('judul', $book->judul) }}" required>
        </div>
        <div style="margin-bottom:0.75rem;">
            <label for="penulis">Penulis</label>
            <input type="text" id="penulis" name="penulis" value="{{ old('penulis', $book->penulis) }}">
        </div>
        <div style="margin-bottom:0.75rem;">
            <label for="penerbit">Penerbit</label>
            <input type="text" id="penerbit" name="penerbit" value="{{ old('penerbit', $book->penerbit) }}">
        </div>
        <div style="margin-bottom:0.75rem;">
            <label for="tahun_terbit">Tahun Terbit</label>
            <input type="number" id="tahun_terbit" name="tahun_terbit" value="{{ old('tahun_terbit', $book->tahun_terbit) }}">
        </div>
        <div style="margin-bottom:1rem;">
            <label for="stok">Stok</label>
            <input type="number" id="stok" name="stok" value="{{ old('stok', $book->stok) }}" min="0" required>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.books.index') }}" class="btn btn-secondary" style="margin-left:0.5rem;">Batal</a>
    </form>
@endsection

