<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;

class AdminTransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with(['user', 'book'])
            ->latest()
            ->get();

        return view('admin.transactions.index', compact('transactions'));
    }

    public function create()
    {
        $anggota = User::where('role', 'siswa')->orderBy('name')->get();
        $books = Book::orderBy('judul')->get();

        return view('admin.transactions.create', compact('anggota', 'books'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'book_id' => ['required', 'exists:books,id'],
            'tanggal_pinjam' => ['required', 'date'],
        ]);

        $book = Book::findOrFail($data['book_id']);

        if ($book->stok < 1) {
            return back()->withErrors(['book_id' => 'Stok buku habis.'])->withInput();
        }

        Transaction::create([
            'user_id' => $data['user_id'],
            'book_id' => $data['book_id'],
            'tanggal_pinjam' => $data['tanggal_pinjam'],
            'status' => 'dipinjam',
        ]);

        $book->decrement('stok');

        return redirect()->route('admin.transactions.index')->with('success', 'Transaksi peminjaman berhasil dibuat.');
    }

    public function edit(Transaction $transaction)
    {
        $anggota = User::where('role', 'siswa')->orderBy('name')->get();
        $books = Book::orderBy('judul')->get();

        return view('admin.transactions.edit', compact('transaction', 'anggota', 'books'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        $data = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'book_id' => ['required', 'exists:books,id'],
            'tanggal_pinjam' => ['required', 'date'],
            'tanggal_kembali' => ['nullable', 'date'],
            'status' => ['required', 'in:dipinjam,dikembalikan'],
        ]);

        $oldStatus = $transaction->status;
        $oldBookId = $transaction->book_id;

        $transaction->update($data);

        // handle stok jika status berubah
        if ($oldStatus === 'dipinjam' && $data['status'] === 'dikembalikan') {
            Book::where('id', $transaction->book_id)->increment('stok');
        } elseif ($oldStatus === 'dikembalikan' && $data['status'] === 'dipinjam') {
            $book = Book::findOrFail($transaction->book_id);
            if ($book->stok < 1) {
                return back()->withErrors(['status' => 'Stok buku habis untuk dipinjam kembali.'])->withInput();
            }
            $book->decrement('stok');
        } elseif ($oldBookId !== $transaction->book_id) {
            // jika buku diganti dalam kondisi masih dipinjam
            Book::where('id', $oldBookId)->increment('stok');
            Book::where('id', $transaction->book_id)->decrement('stok');
        }

        return redirect()->route('admin.transactions.index')->with('success', 'Transaksi berhasil diperbarui.');
    }

    public function destroy(Transaction $transaction)
    {
        if ($transaction->status === 'dipinjam') {
            Book::where('id', $transaction->book_id)->increment('stok');
        }

        $transaction->delete();

        return redirect()->route('admin.transactions.index')->with('success', 'Transaksi berhasil dihapus.');
    }
}

