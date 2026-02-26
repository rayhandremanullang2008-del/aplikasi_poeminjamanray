<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;

class SiswaDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $transaksi = Transaction::with('book')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return view('siswa.dashboard', compact('user', 'transaksi'));
    }
}

