@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Data Buku</h2>

    <a href="{{ route('books.create') }}" class="btn btn-primary">
        Tambah Buku
    </a>
</div>

<div class="card">
    <div class="card-body">

        <table class="table table-bordered table-striped bg-white">
            <thead class="table-dark">
                <tr>
                    <th width="5%">No</th>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th width="10%">Stok</th>
                    <th width="20%">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($books as $book)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $book->judul }}</td>
                        <td>{{ $book->penulis }}</td>
                        <td>{{ $book->stok }}</td>

                        <td>
                            <a href="{{ route('books.edit', $book->id) }}"
                               class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form action="{{ route('books.destroy', $book->id) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus buku ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger btn-sm">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="5" class="text-center">
                            Data buku belum tersedia.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>

    </div>
</div>

@endsection