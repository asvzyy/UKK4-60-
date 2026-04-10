<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoanController extends Controller
{
    public function index()
    {
        $books = Book::where('stock','>',0)->get();
        return view ('siswa.loan.index', compact('books'));
    }
    public function store (Request $request)
    {
        $request->validate([
            'book-id' => 'required|exists:books,id',
        ]);

        $book = Book::find($request->input('book-id'));
        $userId = Auth::id();

        if ($book ->stock <= 0) {
            return back()-> with ('warning', 'Maaf, stok buku ini sudah habis!');
        }
        $alreadyBorrowed = Loan::where('user_id', $userId)
                            ->where ('book_id', $book->id)
                            ->where ('status', 'borrowed')
                            ->exists ();

        if ($alreadyBorrowed) {
            return back ()-> with ('warning', 'Kamu Sedang Meminjam Buku Ini!' . $book-> title . 'Sebelumnya!' );
        }

        Loan::create([
            'user_id' => $userId,
            'book_id' => $book->book_id,
            'Loan_date'=> now(),
            'due_date' => now()->addDays(7),
            'status' => 'borrowed',

        ]);

        $book ->decrement('stock');

        return redirect ()->route('siswa.dashboard')-> with ('success', 'Buku'. $book->title . 'Buku Berhasil Dipinjam!');
    }

    public function returnBook($id)
    {
        $loan = Loan::where('id', $id)
                    -> where ('user_id', Auth::id())
                    -> where ('status', 'borrowed')
                    -> firstOrFail();

        $loan->update([
            'status'=> 'returned',
            'return_date' => now (),
        ]);

        $loan->book->increment('stock');
        return redirect()->route('siswa.dashboard')->with('success', 'buku' . $loan->book->title . ' Buku Berhasil Dikembalikan!');
    }
}
