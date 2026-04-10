<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
Use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SiswaController extends Controller
{
    /**
     * Menampilkan Landing Page
     */
    public function landingPage()
    {
        $countMembers = User::where('role', 'siswa')->count();
        $countActiveLoans = Loan::where('status', 'borrowed')->count();
        $countBooks = Book::count();

        return view('welcome', compact('countBooks', 'countMembers', 'countActiveLoans'));
    }

    /**
     * Menampilkan Dashboard Siswa
     */
    public function index()
    {
        $myLoans = Loan::where('user_id', Auth::id())
                        ->where('status', 'borrowed')
                        ->with('book')
                        ->latest()
                        ->get();

        return view('siswa.dashboard', compact('myLoans'));
    }

    public function borrow(Request $request)
    {
        $search = $request->input('search');
        $category = $request->input('category');

        $query = Book::query();

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%");
            });
        }

        if ($category) {
            $query->where('category_id', $category);
        }

        $books = $query->get();

        $categories = \App\Models\Category::all();

        return view('siswa.borrow', compact('books', 'categories'));
    }

    public function showBooks()
    {
        $books = Book::where('stock', '>', 0)->get();
        $categories = Category::all();

        return view('siswa.borrow', compact('books', 'categories'));
    }
}
