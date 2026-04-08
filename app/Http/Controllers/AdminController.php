<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $countBooks = Book::count();
        $countMembers = User::where('role', 'siswa')->count();
        $countLoans = Loan::where('status', 'borrowed')->count();

        return view('admin.dashboard', compact('countBooks', 'countMembers', 'countLoans'));
    }

    public function manageMembers()
    {
        $members = User::where('role', 'siswa')->get();
        return view('admin.members', compact('members'));
    }

    public function showMember($id)
    {
        $member = User::with(['loans.book'])->findOrFail($id);
        return view('admin.members_detail', compact('member'));
    }

    public function toggleMemberStatus($id)
    {
        $user = User::findOrFail($id);

        $user->status = ($user->status == 'aktif') ? 'nonaktif' : 'aktif';
        $user->save();

        return back()->with('success', 'Status anggota ' . $user->name . ' berhasil diperbarui!');
    }

    public function manageTransactions()
    {
        $transactions = Loan::with(['book', 'user'])->latest()->get();

        return view('admin.transactions', compact('transactions'));
    }

    public function deleteTransaction($id)
    {
        $transaction = Loan::findOrFail($id);
        $transaction->delete();

        return back()->with('success', 'Riwayat transaksi berhasil dihapus!');
    }
}
