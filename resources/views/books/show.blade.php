<x-app-layout>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }

        .detail-bg {
            background: radial-gradient(circle at top right, #1e293b, #0f172a);
            min-height: 100vh;
            padding: 40px 20px;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 32px;
            overflow: hidden;
        }

        .book-cover-glow {
            box-shadow: 0 0 50px rgba(99, 102, 241, 0.2);
            border-radius: 20px;
            transition: transform 0.5s;
        }

        .book-cover-glow:hover {
            transform: scale(1.03) rotate(1deg);
        }

        .info-label {
            color: #94a3b8;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 700;
        }

        .info-value {
            color: #f8fafc;
            font-size: 1.1rem;
            font-weight: 600;
        }

        .pdf-container {
            border-radius: 24px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.1);
            background: #0f172a;
        }

        .status-badge {
            padding: 6px 16px;
            border-radius: 99px;
            font-size: 0.75rem;
            font-weight: 800;
        }
    </style>

    <div class="detail-bg">
        <div class="max-w-6xl mx-auto">

            <div class="flex items-center justify-between mb-8 px-4">
                <a href="{{ route('books.index') }}" class="flex items-center text-slate-400 hover:text-white transition group">
                    <i data-lucide="arrow-left" class="w-5 h-5 mr-2 group-hover:-translate-x-1 transition"></i>
                    Back to Library
                </a>
                <div class="flex gap-3">
                    <a href="{{ route('books.edit', $book->id) }}" class="bg-white/10 hover:bg-white/20 text-white px-5 py-2 rounded-xl text-sm font-bold transition">
                        Edit Book
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                <div class="lg:col-span-1">
                    <div class="glass-card p-8 flex flex-col items-center">
                        <img src="{{ $book->cover ? asset('storage/' . $book->cover) : 'https://via.placeholder.com/400x600?text=No+Cover' }}"
                             alt="{{ $book->title }}"
                             class="book-cover-glow w-full aspect-[2/3] object-cover mb-6">

                        <div class="w-full space-y-4">
                            <div class="flex justify-between items-center">
                                <span class="info-label">Status</span>
                                @if($book->stock > 0)
                                    <span class="status-badge bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 text-center">Tersedia ({{ $book->stock }})</span>
                                @else
                                    <span class="status-badge bg-rose-500/20 text-rose-400 border border-rose-500/30 text-center">Stok Habis</span>
                                @endif
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="info-label">Kategori</span>
                                <span class="info-value text-indigo-400">{{ $book->category->name ?? 'Uncategorized' }}</span>
                            </div>
                        </div>

                        <a href="{{ route('loans.create', ['book_id' => $book->id]) }}"
                           class="w-full mt-8 bg-indigo-600 hover:bg-indigo-500 text-white text-center py-4 rounded-2xl font-extrabold shadow-lg shadow-indigo-600/20 transition {{ $book->stock <= 0 ? 'opacity-50 pointer-events-none' : '' }}">
                            PINJAM BUKU SEKARANG
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-2 space-y-8">

                    <div class="glass-card p-10">
                        <h1 class="text-4xl font-extrabold text-white mb-2 leading-tight">{{ $book->title }}</h1>
                        <p class="text-xl text-indigo-400 font-medium mb-8">By {{ $book->author }}</p>

                        <div class="grid grid-cols-2 md:grid-cols-3 gap-8 mb-10">
                            <div>
                                <p class="info-label mb-1">ISBN</p>
                                <p class="info-value">{{ $book->isbn }}</p>
                            </div>
                            <div>
                                <p class="info-label mb-1">Tahun Terbit</p>
                                <p class="info-value">{{ $book->year }}</p>
                            </div>
                            <div>
                                <p class="info-label mb-1">ID Koleksi</p>
                                <p class="info-value">#BK-{{ str_pad($book->id, 4, '0', STR_PAD_LEFT) }}</p>
                            </div>
                        </div>

                        <div class="border-t border-white/10 pt-8">
                            <p class="info-label mb-4">Sinopsis / Deskripsi</p>
                            <p class="text-slate-300 leading-relaxed italic">
                                "{{ $book->description ?? 'Tidak ada deskripsi untuk buku ini.' }}"
                            </p>
                        </div>
                    </div>

                    @if($book->ebook_file)
                    <div class="space-y-4">
                        <div class="flex items-center gap-2 px-4">
                            <i data-lucide="book-open-check" class="w-6 h-6 text-indigo-400"></i>
                            <h2 class="text-xl font-bold text-white">E-Book Reader Mode</h2>
                        </div>
                        <div class="pdf-container">
                            <div class="bg-slate-800/50 p-3 flex justify-between items-center border-b border-white/5">
                                <span class="text-xs text-slate-400 font-bold uppercase tracking-widest">Digital Preview</span>
                                <a href="{{ asset('storage/' . $book->ebook_file) }}" target="_blank" class="text-xs text-indigo-400 hover:text-white font-bold">Open Fullscreen</a>
                            </div>
                            <iframe src="{{ asset('storage/' . $book->ebook_file) }}#toolbar=0" width="100%" height="600px" style="border: none;"></iframe>
                        </div>
                    </div>
                    @else
                    <div class="glass-card p-6 flex items-center gap-4 border-dashed border-white/10">
                        <div class="bg-white/5 p-3 rounded-xl">
                            <i data-lucide="file-warning" class="w-6 h-6 text-slate-500"></i>
                        </div>
                        <div>
                            <p class="text-white font-bold">E-Book Tidak Tersedia</p>
                            <p class="text-slate-500 text-sm">Hanya tersedia versi cetak fisik di perpustakaan.</p>
                        </div>
                    </div>
                    @endif

                </div>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();
    </script>
</x-app-layout>
