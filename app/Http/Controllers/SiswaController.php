<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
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

    public function showBooks()
    {
        $books = Book::where('stock', '>', 0)->get();

        return view('siswa.borrow', compact('books'));
    }
}
