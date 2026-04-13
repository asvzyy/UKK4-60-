<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function index() {
        $books = Book::all();
        return view('admin/books/index', compact('books'));
    }

    public function create() {
        $categories = Category::all();
        return view('admin.books.create', compact('categories'));
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'cover' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ]);

        if ($request->hasFile('cover')) {
            $path = $request->file('cover')->store('covers', 'public');
            $validated['cover'] = $path;
        }

        Book::create($validated);
        return redirect()->route('admin.books.index')->with('success', 'Berhasil menambahkan koleksi buku baru!');
    }

    public function edit(Book $book) {
        $categories = Category::all();
        return view('admin.books.edit', compact('book', 'categories'));
    }

    public function update(Request $request, Book $book) {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'cover' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ]);

        if ($request->hasFile('cover')) {
            if ($book->cover) {
                Storage::delete('public/' . $book->cover);
            }

            $path = $request->file('cover')->store('covers', 'public');
            $validated['cover'] = $path;
        }

        $book->update($validated);
        return redirect()->route('admin.books.index')->with('success', "Buku tersebut berhasil diedit!");
    }

    public function destroy(Book $book) {
        if ($book->cover) {
            Storage::delete('public/' . $book->cover);
        }

        \App\Models\Loan::where('book_id', $book->id)->delete();
        $book->delete();
        return redirect()->route('admin.books.index')->with('success', "Buku tersebut {$book->title} berhasil dihapus!");
    }
}
