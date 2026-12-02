@extends('layouts.app')
@section('content')
<div class="card mx-auto" style="max-width:420px">
    <div class="card-body">
        <h4 class="mb-3">Daftar</h4>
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
@endsection