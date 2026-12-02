@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Pinjaman Saya</h4>
    <span class="badge text-bg-light border">Aktif: {{ $activeCount }}/{{ $maxActive }}</span>
</div>

<div class="card border-0 shadow-sm">
    <table class="table table-hover mb-0 align-middle">
        <thead>
            <tr><th>Buku</th><th>Dipinjam</th><th>Jatuh tempo</th><th>Status</th></tr>
        </thead>
        <tbody>
        @forelse ($loans as $loan)
            <tr>
                <td>
                    <strong>{{ $loan->book->title }}</strong><br>
                    <small class="text-muted">{{ $loan->book->author }}</small>
                </td>
                <td>{{ $loan->borrowed_at->format('d M Y') }}</td>
                <td>{{ $loan->due_at->format('d M Y') }}</td>
                <td>
                    @if ($loan->isReturned())
                        <span class="badge bg-secondary">Dikembalikan {{ $loan->returned_at->format('d M Y') }}</span>
                    @elseif ($loan->isOverdue())
                        <span class="badge bg-danger">Terlambat</span>
                    @else
                        <span class="badge bg-primary">Dipinjam</span>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="text-center text-muted py-5">
                    Belum ada pinjaman. <a href="{{ route('catalog.index') }}">Lihat katalog</a>
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $loans->links('pagination::bootstrap-5') }}</div>
@endsection