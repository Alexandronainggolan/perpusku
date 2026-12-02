@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <form class="d-flex gap-2" method="GET">
        <input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari judul/penulis">
        <select name="status" class="form-select">
            <option value="">Semua status</option>
            @foreach (['ingin_dibaca','sedang_dibaca','selesai'] as $s)
                <option value="{{ $s }}" @selected(request('status') === $s)>{{ str_replace('_',' ',ucfirst($s)) }}</option>
            @endforeach
        </select>
        <button class="btn btn-outline-primary">Cari</button>
    </form>
    <a href="{{ route('books.create') }}" class="btn btn-primary">+ Tambah Buku</a>
</div>

<div class="card">
    <table class="table table-hover mb-0">
        <thead><tr><th>Judul</th><th>Penulis</th><th>Tahun</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @forelse ($books as $book)
            <tr>
                <td>{{ $book->title }}</td>
                <td>{{ $book->author }}</td>
                <td>{{ $book->year ?? '-' }}</td>
                <td><span class="badge bg-secondary">{{ str_replace('_',' ',$book->status) }}</span></td>
                <td class="text-end">
                    <a href="{{ route('books.edit', $book) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('books.destroy', $book) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Hapus buku ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center text-muted py-4">Belum ada buku.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $books->links('pagination::bootstrap-5') }}</div>
@endsection