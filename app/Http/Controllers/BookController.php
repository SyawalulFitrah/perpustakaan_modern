<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    // 1. TAMPILKAN SEMUA BUKU + FITUR SMART SEARCH
    public function index(Request $request)
    {
        $query = Book::with('category');

        // Logic Smart Search & Filter (Judul, Penulis, Kategori)
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%$search%")
                  ->orWhere('author', 'like', "%$search%")
                  ->orWhereHas('category', function($cat) use ($search) {
                      $cat->where('name', 'like', "%$search%");
                  });
            });
        }

        $books = $query->latest()->get();
        return view('books.index', compact('books'));
    }

    // 2. TAMPILKAN FORM TAMBAH
    public function create()
    {
        $categories = Category::all();
        return view('books.create', compact('categories'));
    }

    // 3. PROSES SIMPAN BUKU BARU
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'category_id' => 'required|exists:categories,id',
            'author' => 'required',
            'isbn' => 'required|unique:books,isbn',
            'cover' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'stock' => 'required|integer',
            'year' => 'required|integer',
        ]);

        $data = $request->all();

        // Handle Upload Cover
        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        Book::create($data);

        return redirect()->route('books.index')->with('success', 'Buku berhasil ditambahkan!');
    }

    // 4. TAMPILKAN FORM EDIT
    public function edit(Book $book)
    {
        $categories = Category::all();
        return view('books.edit', compact('book', 'categories'));
    }

    // 5. PROSES UPDATE BUKU
    public function update(Request $request, Book $book)
    {
        $request->validate([
            'title' => 'required',
            'category_id' => 'required',
            'cover' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('cover')) {
            // Hapus gambar lama jika ada
            if ($book->cover) {
                Storage::disk('public')->delete($book->cover);
            }
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        $book->update($data);

        return redirect()->route('books.index')->with('success', 'Buku berhasil diperbarui!');
    }

    // 6. PROSES HAPUS BUKU
    public function destroy(Book $book)
    {
        // Hapus file gambar dari storage sebelum datanya dihapus
        if ($book->cover) {
            Storage::disk('public')->delete($book->cover);
        }

        $book->delete();

        return redirect()->route('books.index')->with('success', 'Buku berhasil dihapus!');
    }
}
