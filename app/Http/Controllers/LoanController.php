<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Book;
use App\Models\Member;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf; // Wajib ada untuk fitur Export PDF

class LoanController extends Controller
{
    /**
     * Tampilkan daftar transaksi peminjaman
     */
    public function index()
    {
        // Ambil data loan beserta relasi buku dan membernya
        $loans = Loan::with(['book', 'member'])->latest()->get();
        return view('loans.index', compact('loans'));
    }

    /**
     * Tampilkan form untuk pinjam buku
     */
    public function create()
    {
        $books = Book::where('stock', '>', 0)->get(); // Hanya buku yang ada stok
        $members = Member::all();

        // Default tanggal pinjam hari ini, balik 7 hari kemudian
        $today = Carbon::now()->format('Y-m-d');
        $returnDate = Carbon::now()->addDays(7)->format('Y-m-d');

        return view('loans.create', compact('books', 'members', 'today', 'returnDate'));
    }

    /**
     * Proses simpan peminjaman (Kurangi Stok)
     */
    public function store(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'member_id' => 'required|exists:members,id',
            'loan_date' => 'required|date',
            'return_date' => 'required|date|after_or_equal:loan_date',
        ]);

        // 1. Ambil data buku
        $book = Book::findOrFail($request->book_id);

        // 2. Cek apakah stok masih ada (Double Check)
        if ($book->stock <= 0) {
            return back()->with('error', 'Maaf, stok buku ini baru saja habis!');
        }

        // 3. Simpan transaksi
        Loan::create([
            'book_id' => $request->book_id,
            'member_id' => $request->member_id,
            'loan_date' => $request->loan_date,
            'return_date' => $request->return_date,
            'status' => 'dipinjam',
        ]);

        // 4. LOGIKA PINTAR: Kurangi stok buku secara otomatis
        $book->decrement('stock');

        return redirect()->route('loans.index')->with('success', 'Peminjaman berhasil dicatat! Stok buku berkurang.');
    }

    /**
     * Proses pengembalian buku (Tambah Stok)
     */
    public function update(Request $request, Loan $loan)
    {
        // Jika status diubah menjadi 'kembali'
        if ($loan->status == 'dipinjam') {
            $loan->update([
                'status' => 'kembali',
                'actual_return_date' => Carbon::now()->format('Y-m-d'),
            ]);

            // LOGIKA PINTAR: Tambahkan kembali stok buku
            $loan->book->increment('stock');

            return redirect()->route('loans.index')->with('success', 'Buku telah dikembalikan! Stok bertambah otomatis.');
        }

        return back()->with('error', 'Buku ini sudah dikembalikan sebelumnya.');
    }

    /**
     * Hapus riwayat transaksi
     */
    public function destroy(Loan $loan)
    {
        // Jika dihapus saat masih dipinjam, kembalikan stoknya dulu
        if ($loan->status == 'dipinjam') {
            $loan->book->increment('stock');
        }

        $loan->delete();
        return redirect()->route('loans.index')->with('success', 'Data transaksi berhasil dihapus.');
    }

    // --- FITUR ADVANCED (TAMBAHAN BARU) ---

    /**
     * Export Laporan Peminjaman ke PDF
     */
    public function exportPdf()
    {
        $loans = Loan::with(['book', 'member'])->latest()->get();

        // Generate PDF menggunakan view khusus laporan
        $pdf = Pdf::loadView('loans.export_pdf', compact('loans'))
                  ->setPaper('a4', 'landscape'); // Landscape biar tabelnya lega

        return $pdf->download('Laporan-Perpustakaan-' . date('Y-m-d') . '.pdf');
    }

    /**
     * Mengambil data untuk Kalender (FullCalendar)
     */
    public function getCalendarEvents()
    {
        $loans = Loan::with(['book', 'member'])->get();

        $events = $loans->map(function($loan) {
            return [
                'title' => $loan->member->name . ' (' . $loan->book->title . ')',
                'start' => $loan->loan_date,
                'end' => $loan->return_date,
                'color' => $loan->status == 'dipinjam' ? '#ef4444' : '#10b981', // Merah jika dipinjam, Hijau jika kembali
                'url'   => route('loans.index'), // Klik event langsung ke daftar
            ];
        });

        return response()->json($events);
    }
}
