@extends('layouts.app')
@section('content')
<div class="auth-card card border-0 shadow overflow-hidden mx-auto">
    <div class="row g-0">
        <div class="col-md-5 d-none d-md-block auth-img" style="background-image:url('{{ asset('images/perpus-2.jpg') }}')"></div>
        <div class="col-md-7">
            <div class="p-4 p-md-5">
                <h3 class="fw-bold mb-1">Buat akun</h3>
                <p class="text-muted mb-4">Daftar sebagai peminjam untuk mulai meminjam buku.</p>
                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    @foreach ([['name','Nama','text'],['email','Email','email'],['password','Password','password'],['password_confirmation','Konfirmasi Password','password']] as [$f,$label,$type])
                        <div class="mb-3">
                            <label class="form-label">{{ $label }}</label>
                            <input type="{{ $type }}" name="{{ $f }}" value="{{ $type === 'password' ? '' : old($f) }}"
                                   class="form-control @error($f) is-invalid @enderror">
                            @error($f)<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    @endforeach
                    <button class="btn btn-primary w-100">Daftar</button>
                </form>
                <p class="mt-3 mb-0 text-center">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
            </div>
        </div>
    </div>
</div>
@endsection