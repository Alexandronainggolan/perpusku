@extends('layouts.app')
@section('content')
<div class="auth-card card border-0 shadow overflow-hidden mx-auto">
    <div class="row g-0">
        <div class="col-md-5 d-none d-md-block auth-img" style="background-image:url('{{ asset('images/perpus-3.jpg') }}')"></div>
        <div class="col-md-7">
            <div class="p-4 p-md-5">
                <h3 class="fw-bold mb-1">Selamat datang</h3>
                <p class="text-muted mb-4">Masuk untuk meminjam atau mengelola buku.</p>
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control">
                    </div>
                    <button class="btn btn-primary w-100">Masuk</button>
                </form>
                <p class="mt-3 mb-0 text-center">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
            </div>
        </div>
    </div>
</div>
@endsection