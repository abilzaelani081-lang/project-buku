@extends('layouts.app')

@section('content')

<div class="container">
    <h1 class="mb-4">Dashboard Admin</h1>

    <div class="row">

        <!-- Kelola Buku -->
        <div class="col-md-4">
            <div class="card text-white bg-success mb-3 shadow">
                <div class="card-header">
                    Kelola Data Buku
                </div>

                <div class="card-body">
                    <p class="card-text">
                        Tambah, edit, dan hapus data buku.
                    </p>

                    <a href="{{ route('books.index') }}" class="btn btn-light">
                        Buka Menu
                    </a>
                </div>
            </div>
        </div>

        <!-- Kelola Anggota -->
        <div class="col-md-4">
            <div class="card text-white bg-warning mb-3 shadow">
                <div class="card-header">
                    Kelola Anggota
                </div>

                <div class="card-body">
                    <p class="card-text">
                        Manajemen data siswa.
                    </p>

                    <a href="{{ route('users.index') }}" class="btn btn-light">
                        Buka Menu
                    </a>
                </div>
            </div>
        </div>

        <!-- Laporan Transaksi -->
        <div class="col-md-4">
            <div class="card text-white bg-info mb-3 shadow">
                <div class="card-header">
                    Laporan Transaksi
                </div>

                <div class="card-body">
                    <p class="card-text">
                        Lihat riwayat peminjaman buku.
                    </p>

                    <a href="/admin/transactions" class="btn btn-light">
                        Buka Menu
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection