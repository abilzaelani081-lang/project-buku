<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Menampilkan Data Buku
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        $books = Book::all();

        return view('admin.books.index', compact('books'));
    }

    /*
    |--------------------------------------------------------------------------
    | Form Tambah Buku
    |--------------------------------------------------------------------------
    */
    public function create()
    {
        return view('admin.books.create');
    }

    /*
    |--------------------------------------------------------------------------
    | Simpan Buku
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        // Validasi data buku
        $request->validate([
            'judul'     => 'required',
            'penulis'   => 'required',
            'penerbit'  => 'required',
            'stok'      => 'required|integer',
        ]);

        Book::create($request->all());

        return redirect()
            ->route('books.index')
            ->with('success', 'Buku berhasil ditambahkan');
    }

    /*
    |--------------------------------------------------------------------------
    | Form Edit Buku
    |--------------------------------------------------------------------------
    */
    public function edit($id)
    {
        $book = Book::findOrFail($id);

        return view('admin.books.edit', compact('book'));
    }

    /*
    |--------------------------------------------------------------------------
    | Update Buku
    |--------------------------------------------------------------------------
    */
    public function update(Request $request, $id)
    {
        $book = Book::findOrFail($id);

        $book->update($request->all());

        return redirect()
            ->route('books.index')
            ->with('success', 'Buku berhasil diperbarui');
    }

    /*
    |--------------------------------------------------------------------------
    | Hapus Buku
    |--------------------------------------------------------------------------
    */
    public function destroy($id)
    {
        Book::findOrFail($id)->delete();

        return redirect()
            ->route('books.index')
            ->with('success', 'Buku dihapus');
    }
}