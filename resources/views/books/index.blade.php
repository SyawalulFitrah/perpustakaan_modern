<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            📚 Koleksi Perpustakaan
        </h2>
    </x-slot>

    <div class="py-12 bg-cover bg-center min-h-screen" style="background-image: url('https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&q=80');">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Pesan Sukses --}}
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-500/50 backdrop-blur-md border border-green-400 text-white rounded-xl">
                    {{ session('success') }}
                </div>
            @endif

            {{-- --- BAGIAN SMART SEARCH & FILTER (TAMBAHAN BARU) --- --}}
            <div class="mb-6 bg-white/10 backdrop-blur-md p-4 rounded-xl border border-white/20 shadow-lg">
                <form action="{{ route('books.index') }}" method="GET" class="flex flex-col md:flex-row gap-4">
                    <div class="relative flex-grow">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-white/50">
                            <i class="fas fa-search"></i>
                        </span>
                        <input type="text" name="search" value="{{ request('search') }}"
                            class="w-full bg-white/20 border border-white/30 text-white placeholder-white/50 rounded-lg pl-10 pr-4 py-2 focus:ring-indigo-500 focus:border-indigo-500"
                            placeholder="Cari judul, penulis, atau kategori buku...">
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg transition shadow-md">
                            Cari
                        </button>
                        @if(request('search'))
                            <a href="{{ route('books.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition shadow-md flex items-center">
                                <i class="fas fa-times"></i>
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <div class="mb-6 flex justify-between items-center bg-white/20 backdrop-blur-md p-4 rounded-xl border border-white/30 shadow-lg">
                <h3 class="text-white font-bold text-lg">
                    @if(request('search'))
                        Hasil Pencarian: "{{ request('search') }}"
                    @else
                        Daftar Buku Terbaru
                    @endif
                </h3>
                <a href="{{ route('books.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg transition shadow-md">
                    + Tambah Buku Baru
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @forelse($books as $book)
                <div class="bg-white/10 backdrop-blur-lg border border-white/20 rounded-2xl overflow-hidden shadow-xl hover:scale-105 transition-transform duration-300 group">
                    <div class="relative h-64 overflow-hidden">
                        @if($book->cover)
                            <img src="{{ asset('storage/' . $book->cover) }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-gray-700 to-gray-900 flex items-center justify-center text-white">
                                <i class="fas fa-book text-4xl opacity-50"></i>
                                <span class="absolute italic text-xs bottom-2">No Cover Available</span>
                            </div>
                        @endif
                        <span class="absolute top-2 right-2 bg-pink-500 text-white text-[10px] px-2 py-1 rounded-full uppercase font-bold">
                            {{ $book->category->name }}
                        </span>
                    </div>

                    <div class="p-5 text-white">
                        <h4 class="font-bold text-lg truncate">{{ $book->title }}</h4>
                        <p class="text-sm opacity-80 mb-3 italic">Oleh: {{ $book->author }}</p>

                        <div class="flex justify-between items-center mt-4">
                            <span class="text-xs bg-white/20 px-2 py-1 rounded">Stok: {{ $book->stock }}</span>
                            <div class="flex space-x-3">
                                <a href="{{ route('books.edit', $book->id) }}" class="text-blue-400 hover:text-blue-300 transition">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <form action="{{ route('books.destroy', $book->id) }}" method="POST" onsubmit="return confirm('Yakin mau hapus buku ini, Fitrah?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-300 transition">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-span-full py-10 text-center">
                    <p class="text-white text-lg opacity-60">Buku tidak ditemukan, Fitrah. Coba kata kunci lain!</p>
                </div>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>
