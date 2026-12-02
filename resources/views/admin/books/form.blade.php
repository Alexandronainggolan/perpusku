@extends('layouts.app')
@section('content')
<div class="card mx-auto border-0 shadow-sm" style="max-width:600px">
    <div class="card-body">
        <h4 class="mb-3">{{ $book->exists ? 'Edit Buku' : 'Tambah Buku' }}</h4>
        <form method="POST" action="{{ $book->exists ? route('admin.books.update', $book) : route('admin.books.store') }}">
            @csrf
            @if ($book->exists) @method('PUT') @endif

            @foreach ([['title','Judul','text'],['author','Penulis','text'],['category','Kategori','text'],['year','Tahun terbit','number'],['stock','Stok','number']] as [$f,$label,$type])
                <div class="mb-3">
                    <label class="form-label">{{ $label }}</label>
                    <input type="{{ $type }}" name="{{ $f }}" value="{{ old($f, $book->$f) }}"
                           class="form-control @error($f) is-invalid @enderror">
                    @error($f)<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            @endforeach

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $book->description) }}</textarea>
                @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <a href="{{ route('admin.books.index') }}" class="btn btn-secondary">Batal</a>
            <button class="btn btn-primary">Simpan</button>
        </form>
    </div>
</div>
@endsection