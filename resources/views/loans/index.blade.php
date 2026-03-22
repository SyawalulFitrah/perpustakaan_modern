<x-app-layout>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body { background-color: #f8f9fa; }
        .card-main { border: none; border-radius: 20px; box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.05); }
        .table thead th {
            background-color: #f8f9fa;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            color: #6c757d;
            border-top: none;
            padding: 1.25rem 1rem;
        }
        .table tbody td { padding: 1.25rem 1rem; border-bottom: 1px solid #f1f3f5; }
        .avatar-sm {
            width: 40px; height: 40px;
            background: #e9ecef; color: #4e73df;
            display: flex; align-items: center; justify-content: center;
            border-radius: 12px; font-weight: bold;
        }
        .btn-add {
            background: linear-gradient(45deg, #4e73df, #224abe);
            border: none; border-radius: 12px;
            transition: all 0.3s;
        }
        .btn-add:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(78, 115, 223, 0.3); }
        .status-badge { font-size: 0.75rem; font-weight: 700; padding: 0.5em 1em; }
    </style>

    <div class="container py-5">

        <div class="row mb-5 align-items-center">
            <div class="col-md-6">
                <h2 class="fw-bold text-dark mb-1">📦 Sirkulasi Buku</h2>
                <p class="text-muted mb-0">Manajemen peminjaman & pengembalian buku mahasiswa.</p>
            </div>
            <div class="col-md-6 text-md-end mt-3 mt-md-0">
                <a href="{{ route('loans.create') }}" class="btn btn-primary btn-add px-4 py-2 shadow">
                    <i class="fas fa-plus me-2"></i> Buat Peminjaman
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center" role="alert">
                <i class="fas fa-check-circle me-3"></i>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        <div class="card card-main overflow-hidden">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Peminjam</th>
                                <th>Informasi Buku</th>
                                <th class="text-center">Tgl Pinjam</th>
                                <th class="text-center">Status</th>
                                <th class="pe-4 text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($loans as $loan)
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm me-3">
                                            {{ strtoupper(substr($loan->member->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark">{{ $loan->member->name }}</div>
                                            <div class="text-muted small">NIM: {{ $loan->member->nim }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $loan->book->title }}</div>
                                    <div class="text-muted small italic">ISBN: {{ $loan->book->isbn }}</div>
                                </td>
                                <td class="text-center">
                                    <div class="small fw-bold text-dark">{{ \Carbon\Carbon::parse($loan->loan_date)->format('d M Y') }}</div>
                                    <div class="text-muted small">Kembali: {{ \Carbon\Carbon::parse($loan->return_date)->format('d M Y') }}</div>
                                </td>
                                <td class="text-center">
                                    @if($loan->status == 'dipinjam')
                                        <span class="badge status-badge rounded-pill bg-warning-subtle text-warning border border-warning">
                                            <i class="fas fa-history me-1"></i> Dipinjam
                                        </span>
                                    @else
                                        <span class="badge status-badge rounded-pill bg-success-subtle text-success border border-success">
                                            <i class="fas fa-check-circle me-1"></i> Kembali
                                        </span>
                                    @endif
                                </td>
                                <td class="pe-4 text-end">
                                    @if($loan->status == 'dipinjam')
                                    <form action="{{ route('loans.update', $loan->id) }}" method="POST">
                                        @csrf @method('PUT')
                                        <button type="submit" class="btn btn-sm btn-success rounded-pill px-3 shadow-sm" onclick="return confirm('Konfirmasi pengembalian buku?')">
                                            <i class="fas fa-undo me-1"></i> Kembalikan
                                        </button>
                                    </form>
                                    @else
                                        <button class="btn btn-sm btn-light disabled rounded-pill px-3">
                                            <i class="fas fa-check"></i> Selesai
                                        </button>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <div class="py-4">
                                        <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
                                        <p class="text-muted fw-bold">Belum ada transaksi saat ini.</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
