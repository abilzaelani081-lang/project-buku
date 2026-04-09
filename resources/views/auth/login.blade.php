@extends('layouts.app')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-4">

        <div class="card mt-5 shadow-sm">

            <div class="card-header text-center">
                <h4 class="mb-0">BukuGO</h4>
            </div>

            <div class="card-body">

                <form action="{{ route('login') }}" method="POST">
                    @csrf

                    <!-- Username -->
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input
                            type="text"
                            name="username"
                            class="form-control"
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

                    <button type="submit" class="btn btn-primary w-100">
                        Login
                    </button>

                </form>

                <hr>

                <div class="text-center">
                    <p class="mb-2">Belum punya akun?</p>

                    <a href="{{ route('register') }}"
                       class="btn btn-outline-secondary w-100">
                        Daftar Anggota
                    </a>
                </div>

            </div>
        </div>

    </div>
</div>

@endsection