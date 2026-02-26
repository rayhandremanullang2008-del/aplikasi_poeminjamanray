<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Transaction;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalAnggota = User::where('role', 'siswa')->count();
        $totalBuku = Book::count();
        $totalTransaksi = Transaction::count();

        $recentTransactions = Transaction::with(['user', 'book'])
            ->latest()
            ->limit(5)
            ->get();

        $recentBooks = Book::latest()->limit(5)->get();

        return view('admin.dashboard', compact(
            'totalAnggota',
            'totalBuku',
            'totalTransaksi',
            'recentTransactions',
            'recentBooks',
        ));
    }
}

