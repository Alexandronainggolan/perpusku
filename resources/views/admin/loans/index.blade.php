@extends('layouts.app')
@section('content')
<h4 class="mb-3">Daftar Peminjaman</h4>
<div class="card">
    <table class="table table-hover mb-0 align-middle">
        <thead>
            <tr><th>Peminjam</th><th>Buku</th><th>Dipinjam</th><th>Jatuh tempo</th><th>Status</th><th></th></tr>
        </thead>
        <tbody>
        @forelse ($loans as $loan)
            <tr>
                <td>{{ $loan->user->name }}</td>
                <td>{{ $loan->book->title }}</td>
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
                <td class="text-end">
                    @unless ($loan->isReturned())
                        <form action="{{ route('admin.loans.return', $loan) }}" method="POST"
                              onsubmit="return confirm('Tandai buku sudah dikembalikan?')">
                            @csrf @method('PATCH')
                            <button class="btn btn-sm btn-success">Tandai kembali</button>
                        </form>
                    @endunless
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted py-4">Belum ada peminjaman.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $loans->links('pagination::bootstrap-5') }}</div>
@endsection