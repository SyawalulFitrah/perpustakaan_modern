<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\LoanController;
// Import Model agar data bisa ditarik ke Dashboard
use App\Models\Book;
use App\Models\Member;
use App\Models\Loan;
use Illuminate\Support\Facades\DB; // Tambahkan ini untuk fungsi statistik berat

// Tetap import DashboardController jika sewaktu-waktu lu mau pindah logic
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

// --- DASHBOARD DENGAN STATISTIK LENGKAP & DATA KALENDER ---
Route::get('/dashboard', function () {
    // 1. Statistik Dasar (Existing)
    $totalBooks = Book::sum('stock');
    $totalMembers = Member::count();
    $activeLoansCount = Loan::where('status', 'dipinjam')->count(); // Nama diubah dikit biar gak bentrok sama data kalender
    $outOfStock = Book::where('stock', '<=', 0)->count();

    // 2. Data Grafik Pinjaman (Per Bulan) - FITUR BARU
    $monthlyLoans = Loan::selectRaw('MONTH(loan_date) as month, COUNT(*) as count')
        ->whereYear('loan_date', date('Y'))
        ->groupBy('month')
        ->orderBy('month')
        ->pluck('count', 'month')
        ->all();

    $chartData = [];
    for ($i = 1; $i <= 12; $i++) {
        $chartData[] = $monthlyLoans[$i] ?? 0;
    }

    // 3. Buku Paling Populer (Top 5) - FITUR BARU
    $popularBooks = Book::withCount('loans')
        ->orderBy('loans_count', 'desc')
        ->take(5)
        ->get();

    // 4. DATA KALENDER (TAMBAHAN PENTING AGAR TIDAK ERROR)
    $activeLoans = Loan::with(['book', 'member'])->get();

    return view('dashboard', compact(
        'totalBooks',
        'totalMembers',
        'activeLoansCount', // Ini untuk angka statistik
        'activeLoans',      // Ini untuk Foreach Kalender
        'outOfStock',
        'chartData',
        'popularBooks'
    ));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // --- PROFILE ROUTES ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // --- FITUR MANAJEMEN BUKU ---
    Route::resource('books', BookController::class);

    // --- FITUR MANAJEMEN MEMBER ---
    Route::resource('members', MemberController::class);

    // --- FITUR MANAJEMEN PEMINJAMAN (LOANS) ---
    Route::resource('loans', LoanController::class);

    // --- ROUTE ADVANCED (PDF & CALENDAR API) ---
    Route::get('/export-pdf-loans', [LoanController::class, 'exportPdf'])->name('loans.export-pdf');
    Route::get('/calendar-data-api', [LoanController::class, 'getCalendarEvents'])->name('loans.calendar-data');
});

require __DIR__.'/auth.php';
