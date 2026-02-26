@extends('layouts.app')

@section('content')
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;">
        <div>
            <h1 style="font-size:1.1rem;font-weight:600;margin-bottom:0.25rem;">Kelola Anggota</h1>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary" style="padding:0.25rem 0.85rem;font-size:0.8rem;">
                ← Kembali ke Dashboard
            </a>
        </div>
        <a href="{{ route('admin.anggota.create') }}" class="btn btn-primary">Tambah Anggota</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Nama</th>
                <th>Email</th>
                <th style="width:130px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($anggota as $row)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $row->name }}</td>
                    <td>{{ $row->email }}</td>
                    <td>
                        <a href="{{ route('admin.anggota.edit', $row) }}" class="btn btn-secondary" style="padding:0.25rem 0.75rem;margin-right:0.25rem;">Edit</a>
                        <form action="{{ route('admin.anggota.destroy', $row) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" style="padding:0.25rem 0.75rem;" onclick="return confirm('Hapus anggota ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Belum ada anggota.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection

