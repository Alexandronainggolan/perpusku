@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <form class="d-flex gap-2" method="GET">
        <input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari judul/penulis">
        <button class="btn btn-outline-primary">Cari</button>
    </form>
    <a href="{{ route('admin.books.create') }}" class="btn btn-primary">+ Tambah Buku</a>
</div>

<div class="card">
    <table class="table table-hover mb-0 align-middle">
        <thead>
            <tr><th>Judul</th><th>Penulis</th><th>Kategori</th><th>Tahun</th><th>Stok</th><th></th></tr>
        </thead>
        <tbody>
        @forelse ($books as $book)
            <tr>
                <td>{{ $book->title }}</td>
                <td>{{ $book->author }}</td>
                <td>{{ $book->category }}</td>
                <td>{{ $book->year ?? '-' }}</td>
                <td>
                    <span class="badge {{ $book->stock > 0 ? 'bg-success' : 'bg-danger' }}">{{ $book->stock }}</span>
                </td>
                <td class="text-end">
                    <a href="{{ route('admin.books.edit', $book) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('admin.books.destroy', $book) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Hapus buku ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted py-4">Belum ada buku.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $books->links('pagination::bootstrap-5') }}</div>
@endsection