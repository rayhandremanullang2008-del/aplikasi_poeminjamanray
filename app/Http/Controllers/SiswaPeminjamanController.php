<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SiswaPeminjamanController extends Controller
{
    public function index()
    {
        $books = Book::orderBy('judul')->get();

        return view('siswa.peminjaman.index', compact('books'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'book_id' => ['required', 'exists:books,id'],
        ]);

        $book = Book::findOrFail($data['book_id']);

        if ($book->stok < 1) {
            return back()->withErrors(['book_id' => 'Stok buku habis.'])->withInput();
        }

        Transaction::create([
            'user_id' => Auth::id(),
            'book_id' => $book->id,
            'tanggal_pinjam' => now()->toDateString(),
            'status' => 'dipinjam',
        ]);

        $book->decrement('stok');

        return redirect()->route('siswa.dashboard')->with('success', 'Peminjaman buku berhasil.');
    }

    public function pengembalian(Transaction $transaction)
    {
        abort_unless($transaction->user_id === Auth::id(), 403);

        if ($transaction->status === 'dikembalikan') {
            return back();
        }

        $transaction->update([
            'status' => 'dikembalikan',
            'tanggal_kembali' => now()->toDateString(),
        ]);

        Book::where('id', $transaction->book_id)->increment('stok');

        return redirect()->route('siswa.dashboard')->with('success', 'Pengembalian buku berhasil.');
    }
}

