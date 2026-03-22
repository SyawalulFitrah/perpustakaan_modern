<x-app-layout>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        body { font-family: 'Inter', sans-serif; }
        .main-bg {
            background: radial-gradient(circle at top left, #1e293b, #0f172a);
            min-height: 100vh;
            padding: 50px 20px;
        }
        .glass-container {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 32px;
            padding: 40px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }
        .modern-input {
            width: 100%;
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 14px 18px;
            color: #f8fafc;
            outline: none;
        }
        .modern-input:focus { border-color: #fbbf24; box-shadow: 0 0 0 4px rgba(251, 191, 36, 0.15); }
        .btn-update {
            background: linear-gradient(135deg, #fbbf24 0%, #d97706 100%);
            color: white; padding: 16px 32px; border-radius: 16px; font-weight: 800; border: none; cursor: pointer;
        }
    </style>

    <div class="main-bg">
        <div class="max-w-4xl mx-auto">
            <div class="flex justify-between items-end mb-10 px-4 text-white">
                <div>
                    <h1 class="text-4xl font-extrabold tracking-tight">Edit Book</h1>
                    <p class="text-amber-400 font-medium">Ubah informasi buku: {{ $book->title }}</p>
                </div>
                <a href="{{ route('books.index') }}" class="text-slate-400 hover:text-white transition">Back</a>
            </div>

            <div class="glass-container">
                <form action="{{ route('books.update', $book->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT') {{-- PENTING: Untuk Update harus pakai @method('PUT') --}}

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-10">
                        <div class="space-y-6">
                            <div>
                                <label class="text-slate-400 text-sm font-bold mb-2 block">Judul Buku</label>
                                <input type="text" name="title" class="modern-input" value="{{ $book->title }}" required>
                            </div>
                            <div>
                                <label class="text-slate-400 text-sm font-bold mb-2 block">Penulis</label>
                                <input type="text" name="author" class="modern-input" value="{{ $book->author }}" required>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="text-slate-400 text-sm font-bold mb-2 block">ISBN</label>
                                    <input type="text" name="isbn" class="modern-input" value="{{ $book->isbn }}" required>
                                </div>
                                <div>
                                    <label class="text-slate-400 text-sm font-bold mb-2 block">Kategori</label>
                                    <select name="category_id" class="modern-input" required>
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat->id }}" {{ $book->category_id == $cat->id ? 'selected' : '' }}>
                                                {{ $cat->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-6">
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="text-slate-400 text-sm font-bold mb-2 block">Stok</label>
                                    <input type="number" name="stock" class="modern-input" value="{{ $book->stock }}">
                                </div>
                                <div>
                                    <label class="text-slate-400 text-sm font-bold mb-2 block">Tahun</label>
                                    <input type="number" name="year" class="modern-input" value="{{ $book->year }}">
                                </div>
                            </div>
                            <div>
                                <label class="text-slate-400 text-sm font-bold mb-2 block">Deskripsi</label>
                                <textarea name="description" rows="4" class="modern-input">{{ $book->description }}</textarea>
                            </div>
                        </div>

                        <div class="md:col-span-2 mt-6">
                            <label class="text-slate-400 text-sm font-bold mb-2 block">Update Cover (Kosongkan jika tidak ingin ganti)</label>
                            <div class="flex items-center gap-6 p-4 bg-white/5 rounded-2xl border border-white/10">
                                @if($book->cover)
                                    <img src="{{ asset('storage/' . $book->cover) }}" class="w-20 h-28 object-cover rounded-lg shadow-lg">
                                @endif
                                <input type="file" name="cover" class="text-slate-400">
                            </div>
                        </div>
                    </div>

                    <div class="mt-12 flex justify-end">
                        <button type="submit" class="btn-update">UPDATE CHANGES</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script>lucide.createIcons();</script>
</x-app-layout>
