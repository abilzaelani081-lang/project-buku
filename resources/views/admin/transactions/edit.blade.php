@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-warning">
                Edit Status Transaksi
            </div>

            <div class="card-body">
                <form action="{{ route('transactions.update', $transaction->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Peminjam --}}
                    <div class="mb-3">
                        <label class="form-label">Peminjam</label>
                        <input 
                            type="text" 
                            class="form-control" 
                            value="{{ $transaction->user->nama_lengkap }}" 
                            disabled
                        >
                    </div>

                    {{-- Buku --}}
                    <div class="mb-3">
                        <label class="form-label">Buku</label>
                        <input 
                            type="text" 
                            class="form-control" 
                            value="{{ $transaction->book->judul }}" 
                            disabled
                        >
                    </div>

                    {{-- Tanggal Pinjam --}}
                    <div class="mb-3">
                        <label class="form-label">Tanggal Pinjam</label>
                        <input 
                            type="date" 
                            name="tanggal_pinjam" 
                            class="form-control" 
                            value="{{ $transaction->tanggal_pinjam }}" 
                            required
                        >
                    </div>

                    {{-- Status --}}
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="pinjam" {{ $transaction->status == 'pinjam' ? 'selected' : '' }}>
                                Sedang Dipinjam
                            </option>
                            <option value="kembali" {{ $transaction->status == 'kembali' ? 'selected' : '' }}>
                                Sudah Dikembalikan
                            </option>
                        </select>
                        <small class="text-muted">
                            *Mengubah status ke 'Kembali' akan menambah stok buku.
                        </small>
                    </div>

                    {{-- Tombol --}}
                    <div class="d-flex justify-content-between">
                        <button type="submit" class="btn btn-primary">
                            Update
                        </button>
                        <a href="{{ route('transactions.index') }}" class="btn btn-secondary">
                            Batal
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection