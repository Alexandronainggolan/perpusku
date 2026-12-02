@extends('layouts.app')
@section('content')
<div class="card mx-auto" style="max-width:600px">
    <div class="card-body">
        <h4 class="mb-3">{{ $book->exists ? 'Edit Buku' : 'Tambah Buku' }}</h4>
        <form method="POST" action="{{ $book->exists ? route('books.update', $book) : route('books.store') }}">
            @csrf
            @if ($book->exists) @method('PUT') @endif

            @foreach ([['title','Judul','text'],['author','Penulis','text'],['year','Tahun terbit','number']] as [$f,$label,$type])
                <div class="mb-3">
                    <label class="form-label">{{ $label }}</label>
                    <input type="{{ $type }}" name="{{ $f }}" value="{{ old($f, $book->$f) }}"
                           class="form-control @error($f) is-invalid @enderror">
                    @error($f)<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            @endforeach

            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    @foreach (['ingin_dibaca','sedang_dibaca','selesai'] as $s)
                        <option value="{{ $s }}" @selected(old('status', $book->status ?? 'ingin_dibaca') === $s)>
                            {{ str_replace('_',' ',ucfirst($s)) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Catatan</label>
                <textarea name="notes" rows="3" class="form-control">{{ old('notes', $book->notes) }}</textarea>
            </div>
            <a href="{{ route('books.index') }}" class="btn btn-secondary">Batal</a>
            <button class="btn btn-primary">Simpan</button>
        </form>
    </div>
</div>
@endsection