<x-app-layout>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body { background-color: #f4f7f6; }
        .card-custom {
            border: none;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }
        .form-label { font-weight: 600; color: #4e73df; }
        .form-control, .form-select {
            border-radius: 10px;
            padding: 12px;
            border: 1px solid #d1d3e2;
        }
        .form-control:focus {
            border-color: #4e73df;
            box-shadow: 0 0 0 0.25rem rgba(78, 115, 223, 0.1);
        }
        .btn-save {
            background: linear-gradient(45deg, #4e73df, #224abe);
            border: none;
            border-radius: 12px;
            padding: 12px 30px;
            font-weight: bold;
            transition: all 0.3s;
        }
        .btn-save:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(78, 115, 223, 0.4); }
    </style>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">

                <div class="mb-4">
                    <a href="{{ route('members.index') }}" class="text-decoration-none text-muted">
                        <i class="fas fa-arrow-left me-2"></i> Kembali ke Daftar Anggota
                    </a>
                </div>

                <div class="card card-custom p-4">
                    <div class="card-body">
                        <div class="text-center mb-5">
                            <h3 class="fw-bold text-dark">Registrasi Anggota Baru</h3>
                            <p class="text-muted">Masukkan data mahasiswa PSDKU Pelalawan dengan lengkap.</p>
                        </div>

                        @if ($errors->any())
                            <div class="alert alert-danger border-0 rounded-4 mb-4">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('members.store') }}" method="POST">
                            @csrf

                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label class="form-label">Nomor Induk Mahasiswa (NIM)</label>
                                    <input type="text" name="nim" class="form-control" placeholder="Contoh: 202111XXX" value="{{ old('nim') }}" required>
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label class="form-label">Nama Lengkap</label>
                                    <input type="text" name="name" class="form-control" placeholder="Nama sesuai KTM" value="{{ old('name') }}" required>
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label class="form-label">Jenis Kelamin</label>
                                    <select name="gender" class="form-select" required>
                                        <option value="" selected disabled>Pilih Gender</option>
                                        <option value="L" {{ old('gender') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                        <option value="P" {{ old('gender') == 'P' ? 'selected' : '' }}>Perempuan</option>
                                    </select>
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label class="form-label">Nomor WhatsApp/HP</label>
                                    <input type="text" name="phone" class="form-control" placeholder="08XXXXXXXXXX" value="{{ old('phone') }}" required>
                                </div>

                                <div class="col-12 mb-4">
                                    <label class="form-label">Alamat Lengkap</label>
                                    <textarea name="address" class="form-control" rows="3" placeholder="Alamat domisili saat ini...">{{ old('address') }}</textarea>
                                </div>
                            </div>

                            <div class="d-grid mt-3">
                                <button type="submit" class="btn btn-primary btn-save">
                                    <i class="fas fa-save me-2"></i> Simpan Data Anggota
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
