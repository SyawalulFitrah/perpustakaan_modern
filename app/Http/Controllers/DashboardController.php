<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Member;
use App\Models\Loan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Ambil data Statistik (Untuk Angka di Card)
        $totalBooks = Book::count();
        $totalMembers = Member::count();
        $totalActiveLoans = Loan::where('status', 'dipinjam')->count();
        $totalReturned = Loan::where('status', 'kembali')->count();

        // 2. Ambil data untuk Kalender (Semua Transaksi)
        $activeLoans = Loan::with(['book', 'member'])->get();

        // 3. Ambil 5 Transaksi Terbaru (Untuk Tabel di Bawah Kalender)
        $recentTransactions = Loan::with(['book', 'member'])->latest()->limit(5)->get();

        return view('dashboard', compact(
            'totalBooks',
            'totalMembers',
            'totalActiveLoans',
            'totalReturned',
            'activeLoans',
            'recentTransactions'
        ));
    }
}
