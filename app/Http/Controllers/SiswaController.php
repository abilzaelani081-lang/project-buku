<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class SiswaController extends Controller
{
    public function index() {
        // Fitur Pencarian & List Buku
        $books = Book::all();

        // List buku yang sedang dipinjam user ini
        $myBooks = Transaction::where('user_id', Auth::id())
            ->where('status', 'pinjam')
            ->get();

        return view('siswa.dashboard', compact('books', 'myBooks'));
    }

    public function pinjamBuku($book_id) {
        $book = Book::findOrFail($book_id);

        if($book->stok > 0){
            Transaction::create([
                'user_id' => Auth::id(),
                'book_id' => $book_id,
                'tanggal_pinjam' => Carbon::now(),
                'status' => 'pinjam'
            ]);

            $book->decrement('stok');

            return back()->with('success', 'Buku berhasil dipinjam');
        }

        return back()->with('error', 'Stok habis!');
    }

    public function kembalikanBuku($transaction_id) {
        $transaksi = Transaction::where('id', $transaction_id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $transaksi->update([
            'tanggal_kembali' => Carbon::now(),
            'status' => 'kembali'
        ]);

        $transaksi->book->increment('stok');

        return back()->with('success', 'Buku berhasil dikembalikan');
    }
 

    public function pinjamBukuRequest(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id'
        ]);

        // Lempar ke function lama
        return $this->pinjamBuku($request->book_id);
    }

    public function kembalikanBukuRequest(Request $request)
    {
        $request->validate([
            'transaction_id' => 'required|exists:transactions,id'
        ]);

        // Lempar ke function lama
        return $this->kembalikanBuku($request->transaction_id);
    }
}