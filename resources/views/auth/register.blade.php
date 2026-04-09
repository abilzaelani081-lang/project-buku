@extends('layouts.app')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-6">

        <div class="card mt-5 shadow-sm">

            <div class="card-header text-center">
                <h4 class="mb-0">Daftar Anggota Baru</h4>
            </div>

            <div class="card-body">

                {{-- ERROR VALIDATION --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('register') }}" method="POST">
                    @csrf

                    <!-- Nama Lengkap -->
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input
                            type="text"
                            name="nama_lengkap"
                            class="form-control"
                            value="{{ old('nama_lengkap') }}"
                            required
                        >
                    </div>

                    <!-- Username -->
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input
                            type="text"
                            name="username"
                            class="form-control"
                            value="{{ old('username') }}"
                            required
                        >
                    </div>

                    <!-- Password -->
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            required
                        >
                    </div>

                    <!-- Alamat -->
                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea
                            name="alamat"
                            class="form-control"
                            rows="3"
                        >{{ old('alamat') }}</textarea>
                    </div>

                    <!-- Button -->
                    <div class="d-flex justify-content-between">
                        <button type="submit" class="btn btn-success">
                            Daftar
                        </button>

                        <a href="{{ route('login') }}" class="btn btn-link">
                            Kembali ke Login
                        </a>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

@endsection