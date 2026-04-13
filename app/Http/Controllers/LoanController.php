<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoanController extends Controller
{
    public function index()
    {
        $books = Book::where('stock', '>', 0)->get();
        return view('siswa.loan.index', compact('books'));
    }

    public function store(Request $request)

    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
        ]);

        $book = Book::find($request->book_id);
        $userId = Auth::id();

        if ($book->stock <= 0) {
            return back()->with('warning', 'Maaf, stok buku sedang tidak tersedia!');
        }

        $alreadyBorrowed = Loan::where('user_id', $userId)
                            ->where('book_id', $request->book_id)
                            ->where('status', 'borrowed')
                            ->exists();

        if ($alreadyBorrowed) {
            return back()->with('warning', 'Kamu sedang meminjam buku ' . $book->title . ' sebelumnya!');
        }

        Loan::create([
            'user_id'   => $userId,
            'book_id'   => $request->book_id,
            'loan_date' => now(),
            'due_date'  => now()->addDays(7),
            'status'    => 'borrowed'
        ]);

        $book->decrement('stock');

        return redirect()->route('siswa.dashboard')->with('success', 'Buku ' . $book->title . ' telah berhasil dipinjam!');
    }

    public function returnBook($id)
    {
        $loan = Loan::where('id', $id)
                    ->where('user_id', Auth::id())
                    ->where('status', 'borrowed')
                    ->firstOrFail();

        $loan->update([
            'status' => 'returned',
            'return_date' => now()
        ]);

        $loan->book->increment('stock');

        return redirect()->route('siswa.dashboard')->with('success', 'Buku' . $loan->book->title . ' telah berhasil dikembalikan!');
    }
}
