@extends('layouts.app')

@section('content')
    <h1 style="font-size:1.25rem;font-weight:600;margin-bottom:1rem;">Register Siswa</h1>

    <form action="{{ route('register.post') }}" method="POST" style="max-width:400px;">
        @csrf
        <div style="margin-bottom:0.75rem;">
            <label for="name">Nama Lengkap</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required>
        </div>
        <div style="margin-bottom:0.75rem;">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
        </div>
        <div style="margin-bottom:0.75rem;">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        <div style="margin-bottom:1rem;">
            <label for="password_confirmation">Konfirmasi Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required>
        </div>
        <button type="submit" class="btn btn-primary">Daftar</button>
        <a href="{{ route('login') }}" style="margin-left:0.5rem;font-size:0.85rem;">Sudah punya akun? Login</a>
    </form>
@endsection

