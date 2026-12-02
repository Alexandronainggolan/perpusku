<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PerpusKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-primary mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('books.index') }}">📚 PerpusKu</a>
        @auth
            <form action="{{ route('logout') }}" method="POST" class="d-flex align-items-center gap-2">
                @csrf
                <span class="text-white">{{ auth()->user()->name }}</span>
                <button class="btn btn-sm btn-light">Keluar</button>
            </form>
        @endauth
    </div>
</nav>
<main class="container pb-5">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @yield('content')
</main>
</body>
</html>