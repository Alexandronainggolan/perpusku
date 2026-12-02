@extends('layouts.app')
@section('content')
@php $isAdmin = auth()->user()->isAdmin(); @endphp

<a href="{{ route('catalog.index') }}" class="text-decoration-none">&larr; Kembali ke katalog</a>

<div class="card border-0 shadow-sm mt-3 overflow-hidden">
    <div class="row g-0">
        <div class="col-md-4">
            @if ($book->coverUrl())
                <img src="{{ $book->coverUrl() }}" alt="Sampul {{ $book->title }}"
                     style="width:100%;height:100%;min-height:340px;object-fit:cover">
            @else
                <div class="book-cover h-100" style="min-height:340px;border-radius:0;background:#7a4a21;font-size:6rem">
                    {{ mb_strtoupper(mb_substr($book->title, 0, 1)) }}
                </div>
            @endif
        </div>
        <div class="col-md-8">
            <div class="p-4 p-md-5">
                <span class="badge text-bg-light border mb-2">{{ $book->category }}</span>
                <h2 class="fw-bold mb-1">{{ $book->title }}</h2>
                <p class="text-muted mb-4">
                    {{ $book->author }}
                    @if ($book->year) &middot; {{ $book->year }} @endif
                </p>

                <h6 class="fw-bold">Deskripsi</h6>
                <p class="text-muted">{{ $book->description ?: 'Belum ada deskripsi untuk buku ini.' }}</p>

                <p class="mb-4">
                    <span class="{{ $book->stock > 0 ? 'text-success' : 'text-danger' }} fw-semibold">
                        {{ $book->stock > 0 ? 'Tersedia: ' . $book->stock . ' eksemplar' : 'Stok habis' }}
                    </span>
                </p>

                @if ($isAdmin)
                    <a href="{{ route('admin.books.edit', $book) }}" class="btn btn-outline-primary">Edit buku ini</a>
                @elseif ($isBorrowed)
                    <button class="btn btn-outline-secondary" disabled>Sedang Anda pinjam</button>
                @elseif ($book->stock < 1)
                    <button class="btn btn-outline-secondary" disabled>Stok habis</button>
                @else
                    <form action="{{ route('member.loans.store', $book) }}" method="POST"
                          onsubmit="return confirm('Pinjam buku ini selama {{ $loanDays }} hari?')">
                        @csrf
                        <button class="btn btn-primary btn-lg">Pinjam buku ini</button>
                        <div class="form-text mt-2">
                            Masa pinjam {{ $loanDays }} hari. Pinjaman aktif Anda: {{ $activeCount }}/{{ $maxActive }}.
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>

@if ($related->isNotEmpty())
    <h5 class="fw-bold mt-5 mb-3">Buku lain di kategori {{ $book->category }}</h5>
    <div class="row g-4">
        @foreach ($related as $item)
            <div class="col-md-4">
                <a href="{{ route('catalog.show', $item) }}" class="text-decoration-none text-dark">
                    <div class="card book-card h-100">
                        @include('partials.book-cover', ['book' => $item, 'height' => 160])
                        <div class="card-body">
                            <h6 class="fw-bold mb-1">{{ $item->title }}</h6>
                            <p class="text-muted small mb-0">{{ $item->author }}</p>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
@endif
@endsection