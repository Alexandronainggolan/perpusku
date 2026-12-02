@extends('layouts.app')

@section('hero')
<section class="hero" style="background-image:url('{{ asset('images/perpus-1.jpg') }}')">
    <div class="hero-overlay">
        <div class="container">
            <h1 class="display-6">Halo, {{ auth()->user()->name }} 👋</h1>
            <p class="lead mb-4">Temukan buku yang ingin Anda baca, lalu pinjam dalam satu klik.</p>
            <form method="GET" class="row g-2" style="max-width:720px">
                <div class="col-md-6">
                    <input name="q" value="{{ request('q') }}" class="form-control form-control-lg" placeholder="Cari judul atau penulis">
                </div>
                <div class="col-md-4">
                    <select name="category" class="form-select form-select-lg">
                        <option value="">Semua kategori</option>
                        @foreach ($categories as $c)
                            <option value="{{ $c }}" @selected(request('category') === $c)>{{ $c }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-grid">
                    <button class="btn btn-primary btn-lg">Cari</button>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection

@section('content')
@php
    $covers = ['#7a4a21', '#2f6f5e', '#8a3b3b', '#3b5a8a', '#6b5b95'];
    $isAdmin = auth()->user()->isAdmin();
@endphp

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Katalog Buku</h4>
    @unless ($isAdmin)
        <span class="badge text-bg-light border">Pinjaman aktif: {{ count($activeBookIds) }}/{{ $maxActive }}</span>
    @endunless
</div>

<div class="row g-4">
    @forelse ($books as $book)
        <div class="col-md-6 col-lg-4">
            <div class="card book-card h-100">
                                <a href="{{ route('catalog.show', $book) }}">
                    @include('partials.book-cover', ['book' => $book, 'height' => 220])
                </a>
                <div class="card-body d-flex flex-column">
                    <span class="badge text-bg-light border align-self-start mb-2">{{ $book->category }}</span>
                    <h6 class="fw-bold mb-1">
    <a href="{{ route('catalog.show', $book) }}" class="text-decoration-none text-dark">{{ $book->title }}</a>
</h6>
                    <p class="text-muted small mb-2">{{ $book->author }} @if ($book->year) &middot; {{ $book->year }} @endif</p>
                    <p class="small text-muted flex-grow-1">{{ \Illuminate\Support\Str::limit($book->description, 80) }}</p>

                    <div class="d-flex justify-content-between align-items-center">
                        <span class="small {{ $book->stock > 0 ? 'text-success' : 'text-danger' }}">
                            {{ $book->stock > 0 ? 'Tersedia: ' . $book->stock : 'Stok habis' }}
                        </span>

                        @if ($isAdmin)
                            <span class="small text-muted">Mode admin</span>
                        @elseif (in_array($book->id, $activeBookIds))
                            <button class="btn btn-sm btn-outline-secondary" disabled>Sedang dipinjam</button>
                        @elseif ($book->stock < 1)
                            <button class="btn btn-sm btn-outline-secondary" disabled>Habis</button>
                        @else
                            <form action="{{ route('member.loans.store', $book) }}" method="POST" class="mb-0"
                                  onsubmit="return confirm('Pinjam buku ini selama 7 hari?')">
                                @csrf
                                <button class="btn btn-sm btn-primary">Pinjam</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><p class="text-center text-muted py-5">Buku tidak ditemukan.</p></div>
    @endforelse
</div>

<div class="mt-4">{{ $books->links('pagination::bootstrap-5') }}</div>

{{-- Cara meminjam --}}
<section class="row g-4 align-items-center mt-5">
    <div class="col-md-6">
        <img src="{{ asset('images/perpus-2.jpg') }}" alt="Antrean di meja peminjaman" class="section-img">
    </div>
    <div class="col-md-6">
        <h4 class="fw-bold mb-3">Cara meminjam</h4>
        <div class="d-flex gap-3 mb-3"><span class="step-num">1</span><div><strong>Cari buku</strong><br><span class="text-muted">Gunakan pencarian atau filter kategori.</span></div></div>
        <div class="d-flex gap-3 mb-3"><span class="step-num">2</span><div><strong>Klik Pinjam</strong><br><span class="text-muted">Maksimal {{ $maxActive }} buku sekaligus, masa pinjam 7 hari.</span></div></div>
        <div class="d-flex gap-3"><span class="step-num">3</span><div><strong>Kembalikan ke petugas</strong><br><span class="text-muted">Petugas akan menandai buku sudah kembali di meja peminjaman.</span></div></div>
    </div>
</section>

{{-- Ruang baca --}}
<section class="row g-4 align-items-center mt-5 flex-md-row-reverse">
    <div class="col-md-6">
        <img src="{{ asset('images/perpus-3.jpg') }}" alt="Ruang baca" class="section-img">
    </div>
    <div class="col-md-6">
        <h4 class="fw-bold mb-3">Ruang baca yang nyaman</h4>
        <p class="text-muted">Pinjam untuk dibawa pulang, atau baca langsung di ruang baca kami. Meja luas, pencahayaan alami, dan ribuan buku di rak sekitar Anda.</p>
    </div>
</section>
@endsection