<x-app-layout>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://unpkg.com/html5-qrcode"></script>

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

        .input-group {
            position: relative;
            margin-bottom: 25px;
        }

        .input-group label {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #94a3b8;
            font-size: 0.875rem;
            font-weight: 600;
            margin-bottom: 10px;
            transition: 0.3s;
        }

        .modern-input {
            width: 100%;
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 14px 18px;
            color: #f8fafc;
            font-size: 1rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            outline: none;
        }

        .modern-input:focus {
            border-color: #6366f1;
            background: rgba(15, 23, 42, 0.8);
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.15);
            transform: translateY(-2px);
        }

        .modern-input::placeholder { color: rgba(255,255,255,0.2); }

        .btn-save {
            background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
            color: white;
            padding: 16px 32px;
            border-radius: 16px;
            font-weight: 800;
            letter-spacing: 0.5px;
            border: none;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 10px 20px -5px rgba(79, 70, 229, 0.4);
        }

        .btn-save:hover {
            transform: scale(1.02);
            box-shadow: 0 15px 30px -5px rgba(79, 70, 229, 0.6);
        }

        .upload-area {
            border: 2px dashed rgba(255, 255, 255, 0.15);
            border-radius: 20px;
            padding: 40px;
            text-align: center;
            transition: 0.3s;
            cursor: pointer;
            background: rgba(255, 255, 255, 0.02);
        }

        .upload-area:hover {
            border-color: #6366f1;
            background: rgba(99, 102, 241, 0.05);
        }

        #reader {
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid rgba(255,255,255,0.1) !important;
        }
    </style>

    <div class="main-bg">
        <div class="max-w-4xl mx-auto">

            <div class="flex justify-between items-end mb-10 px-4">
                <div>
                    <h1 class="text-4xl font-extrabold text-white tracking-tight">New Collection</h1>
                    <p class="text-indigo-400 font-medium">Tambah koleksi pustaka lu ke database.</p>
                </div>
                <a href="{{ route('books.index') }}" class="text-slate-400 hover:text-white transition">Cancel</a>
            </div>

            <div class="glass-container mb-8 p-6">
                <label class="text-white font-bold mb-4 flex items-center gap-2">
                    <i data-lucide="scan-barcode" class="w-5 h-5 text-indigo-400"></i> Smart Scan Barcode
                </label>
                <div id="reader"></div>
            </div>

            <div class="glass-container">
                <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-10">

                        <div class="space-y-6">
                            <div class="input-group">
                                <label><i data-lucide="book-open" class="w-4 h-4"></i> Judul Buku</label>
                                <input type="text" name="title" class="modern-input" placeholder="e.g. Harry Potter" required>
                            </div>

                            <div class="input-group">
                                <label><i data-lucide="user" class="w-4 h-4"></i> Penulis</label>
                                <input type="text" name="author" class="modern-input" placeholder="J.K. Rowling" required>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div class="input-group">
                                    <label><i data-lucide="hash" class="w-4 h-4"></i> ISBN</label>
                                    <input type="text" name="isbn" id="isbn_input" class="modern-input" placeholder="978-..." required>
                                </div>
                                <div class="input-group">
                                    <label><i data-lucide="layers" class="w-4 h-4"></i> Kategori</label>
                                    <select name="category_id" class="modern-input" required>
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-6">
                            <div class="grid grid-cols-2 gap-4">
                                <div class="input-group">
                                    <label><i data-lucide="archive" class="w-4 h-4"></i> Stok</label>
                                    <input type="number" name="stock" class="modern-input" value="0">
                                </div>
                                <div class="input-group">
                                    <label><i data-lucide="calendar" class="w-4 h-4"></i> Tahun</label>
                                    <input type="number" name="year" class="modern-input" value="2026">
                                </div>
                            </div>

                            <div class="input-group">
                                <label><i data-lucide="align-left" class="w-4 h-4"></i> Deskripsi Singkat</label>
                                <textarea name="description" rows="4" class="modern-input" placeholder="Tulis sinopsis..."></textarea>
                            </div>

                            <div class="input-group">
                                <label><i data-lucide="file-text" class="w-4 h-4"></i> E-Book File (PDF)</label>
                                <input type="file" name="ebook_file" class="modern-input" accept=".pdf">
                            </div>
                        </div>

                        <div class="md:col-span-2 mt-4">
                            <label class="mb-3 text-slate-400 font-semibold block">Book Cover</label>
                            <div class="upload-area" onclick="document.getElementById('fileInput').click()">
                                <i data-lucide="image-plus" class="w-12 h-12 text-indigo-500 mx-auto mb-3"></i>
                                <p class="text-white font-bold">Click to upload cover</p>
                                <p class="text-slate-500 text-sm mt-1">PNG or JPG (Max. 2MB)</p>
                                <input type="file" id="fileInput" name="cover" class="hidden" onchange="updateFileName(this)">
                                <div id="fileName" class="mt-4 text-indigo-400 font-medium hidden italic"></div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-12 flex justify-end">
                        <button type="submit" class="btn-save">
                            SAVE TO LIBRARY
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Initialize Icons
        lucide.createIcons();

        // Update File Name
        function updateFileName(input) {
            const display = document.getElementById('fileName');
            if (input.files.length > 0) {
                display.innerText = "Selected: " + input.files[0].name;
                display.classList.remove('hidden');
            }
        }

        // QR SCANNER LOGIC
        function onScanSuccess(decodedText, decodedResult) {
            document.getElementById('isbn_input').value = decodedText;
            // Beri feedback visual kalau berhasil
            const isbnField = document.getElementById('isbn_input');
            isbnField.style.borderColor = '#10b981';
            setTimeout(() => { isbnField.style.borderColor = 'rgba(255, 255, 255, 0.1)'; }, 2000);
        }

        let html5QrcodeScanner = new Html5QrcodeScanner("reader", { fps: 10, qrbox: 250 });
        html5QrcodeScanner.render(onScanSuccess);
    </script>
</x-app-layout>
