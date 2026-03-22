<x-app-layout>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card border-0 shadow-lg rounded-4 p-4">
                    <h3 class="fw-bold mb-4 text-center text-primary">Form Pinjam Buku</h3>

                    <form action="{{ route('loans.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-bold">Pilih Mahasiswa (Member)</label>
                            <select name="member_id" class="form-select rounded-3" required>
                                <option value="" selected disabled>-- Pilih Mahasiswa --</option>
                                @foreach($members as $member)
                                    <option value="{{ $member->id }}">{{ $member->nim }} - {{ $member->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Pilih Buku</label>
                            <select name="book_id" class="form-select rounded-3" required>
                                <option value="" selected disabled>-- Pilih Buku --</option>
                                @foreach($books as $book)
                                    <option value="{{ $book->id }}">{{ $book->title }} (Stok: {{ $book->stock }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Tgl Pinjam</label>
                                <input type="date" name="loan_date" class="form-control" value="{{ $today }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Tgl Kembali</label>
                                <input type="date" name="return_date" class="form-control" value="{{ $returnDate }}" required>
                            </div>
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-primary py-3 fw-bold rounded-3 shadow-sm">
                                <i class="fas fa-save me-2"></i> Konfirmasi Peminjaman
                            </button>
                            <a href="{{ route('loans.index') }}" class="btn btn-link text-muted mt-2">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
