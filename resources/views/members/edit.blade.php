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
        .btn-update {
            background: linear-gradient(45deg, #f6c23e, #f4b619);
            border: none;
            border-radius: 12px;
            padding: 12px 30px;
            font-weight: bold;
            color: #fff;
            transition: all 0.3s;
        }
        .btn-update:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(246, 194, 62, 0.4); color: #fff; }
    </style>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">

                <div class="mb-4 text-between d-flex justify-content-between align-items-center">
                    <a href="{{ route('members.index') }}" class="text-decoration-none text-muted">
                        <i class="fas fa-arrow-left me-2"></i> Kembali
                    </a>
                    <span class="badge bg-secondary">ID Member: #{{ $member->id }}</span>
                </div>

                <div class="card card-custom p-4">
                    <div class="card-body">
                        <div class="text-center mb-5">
                            <h3 class="fw-bold text-dark">Edit Data Anggota</h3>
                            <p class="text-muted">Perbarui informasi mahasiswa <strong>{{ $member->name }}</strong></p>
                        </div>

                        @if ($errors->any())
                            <div class="alert alert-danger border-0 rounded-4 mb-4">
                                <ul class="mb-0 text-sm">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('members.update', $member->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label class="form-label">NIM (Nomor Induk Mahasiswa)</label>
                                    <input type="text" name="nim" class="form-control" value="{{ old('nim', $member->nim) }}" required>
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label class="form-label">Nama Lengkap</label>
                                    <input type="text" name="name" class="form-control" value="{{ old('name', $member->name) }}" required>
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label class="form-label">Jenis Kelamin</label>
                                    <select name="gender" class="form-select" required>
                                        <option value="L" {{ $member->gender == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                        <option value="P" {{ $member->gender == 'P' ? 'selected' : '' }}>Perempuan</option>
                                    </select>
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label class="form-label">Nomor WhatsApp</label>
                                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $member->phone) }}" required>
                                </div>

                                <div class="col-12 mb-4">
                                    <label class="form-label">Alamat Lengkap</label>
                                    <textarea name="address" class="form-control" rows="3">{{ old('address', $member->address) }}</textarea>
                                </div>
                            </div>

                            <div class="d-grid mt-3">
                                <button type="submit" class="btn btn-warning btn-update text-white">
                                    <i class="fas fa-sync-alt me-2"></i> Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
