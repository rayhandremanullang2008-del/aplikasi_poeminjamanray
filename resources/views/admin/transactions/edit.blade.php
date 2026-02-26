@extends('layouts.app')

@section('content')
    <h1 style="font-size:1.1rem;font-weight:600;margin-bottom:1rem;">Edit Transaksi</h1>

    <form action="{{ route('admin.transactions.update', $transaction) }}" method="POST" style="max-width:500px;">
        @csrf
        @method('PUT')
        <div style="margin-bottom:0.75rem;">
            <label for="user_id">Anggota</label>
            <select id="user_id" name="user_id" required>
                @foreach ($anggota as $a)
                    <option value="{{ $a->id }}" @selected(old('user_id', $transaction->user_id) == $a->id)>{{ $a->name }} ({{ $a->email }})</option>
                @endforeach
            </select>
        </div>
        <div style="margin-bottom:0.75rem;">
            <label for="book_id">Buku</label>
            <select id="book_id" name="book_id" required>
                @foreach ($books as $b)
                    <option value="{{ $b->id }}" @selected(old('book_id', $transaction->book_id) == $b->id)>
                        {{ $b->judul }} - Stok: {{ $b->stok }}
                    </option>
                @endforeach
            </select>
        </div>
        <div style="margin-bottom:0.75rem;">
            <label for="tanggal_pinjam">Tanggal Pinjam</label>
            <input type="date" id="tanggal_pinjam" name="tanggal_pinjam" value="{{ old('tanggal_pinjam', $transaction->tanggal_pinjam) }}" required>
        </div>
        <div style="margin-bottom:0.75rem;">
            <label for="tanggal_kembali">Tanggal Kembali</label>
            <input type="date" id="tanggal_kembali" name="tanggal_kembali" value="{{ old('tanggal_kembali', $transaction->tanggal_kembali) }}">
        </div>
        <div style="margin-bottom:1rem;">
            <label for="status">Status</label>
            <select id="status" name="status" required>
                <option value="dipinjam" @selected(old('status', $transaction->status) === 'dipinjam')>Dipinjam</option>
                <option value="dikembalikan" @selected(old('status', $transaction->status) === 'dikembalikan')>Dikembalikan</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.transactions.index') }}" class="btn btn-secondary" style="margin-left:0.5rem;">Batal</a>
    </form>
@endsection

