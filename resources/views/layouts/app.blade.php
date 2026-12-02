<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand navbar-dark bg-primary mb-4">
    <div class="container">
        <a class="navbar-brand" href="/">📚 Perpustakaan</a>
        @auth
            <div class="d-flex align-items-center gap-3">
                @if (auth()->user()->isAdmin())
                    <a class="text-white text-decoration-none" href="{{ route('admin.books.index') }}">Kelola Buku</a>
                    <a class="text-white text-decoration-none" href="{{ route('admin.loans.index') }}">Peminjaman</a>
                @else
                    <a class="text-white text-decoration-none" href="{{ route('catalog.index') }}">Katalog</a>
                    <a class="text-white text-decoration-none" href="{{ route('member.loans.index') }}">Pinjaman Saya</a>
                @endif
                <form action="{{ route('logout') }}" method="POST" class="d-flex align-items-center gap-2">
                    @csrf
                    <span class="text-white">{{ auth()->user()->name }}</span>
                    <button class="btn btn-sm btn-light">Keluar</button>
                </form>
            </div>
        @endauth
    </div>
</nav>
<main class="container pb-5">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @yield('content')
</main>
</body>
</html>