<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // ===============================
    // DASHBOARD ADMIN
    // ===============================
    public function index()
    {
        $totalBuku = Book::count();
        $totalSiswa = User::where('role', 'siswa')->count();

        return view('admin.dashboard', compact('totalBuku', 'totalSiswa'));
    }

    // ===============================
    // FUNCTION PAKAI REQUEST
    // ===============================
    public function store(Request $request)
    {
        // Validasi data
        $request->validate([
            'judul' => 'required',
            'penulis' => 'required'
        ]);

        // Simpan buku
        Book::create([
            'judul' => $request->judul,
            'penulis' => $request->penulis,
        ]);

        return redirect()->back()->with('success', 'Buku berhasil ditambahkan');
    }
}