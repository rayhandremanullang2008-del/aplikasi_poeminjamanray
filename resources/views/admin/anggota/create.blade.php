@extends('layouts.app')

@section('content')
    <h1 style="font-size:1.1rem;font-weight:600;margin-bottom:1rem;">Tambah Anggota</h1>

    <form action="{{ route('admin.anggota.store') }}" method="POST" style="max-width:450px;">
        @csrf
        <div style="margin-bottom:0.75rem;">
            <label for="name">Nama Lengkap</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required>
        </div>
        <div style="margin-bottom:0.75rem;">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
        </div>
        <div style="margin-bottom:1rem;">
            <label for="password">Password (minimal 6 karakter)</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.anggota.index') }}" class="btn btn-secondary" style="margin-left:0.5rem;">Batal</a>
    </form>
@endsection

