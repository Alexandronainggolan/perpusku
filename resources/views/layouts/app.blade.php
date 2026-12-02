<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Perpustakaan Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --brand: #7a4a21; --brand-dark: #613a19; --cream: #faf6f0; }
        body { font-family: 'Poppins', system-ui, sans-serif; background: var(--cream); color: #2b2118; }
        .navbar { background: #fff; border-bottom: 1px solid #eadfce; }
        .navbar-brand { color: var(--brand) !important; font-weight: 700; }
        .nav-link-custom { color: #5b4632; text-decoration: none; font-weight: 500; }
        .nav-link-custom:hover { color: var(--brand); }

        .btn-primary {
            --bs-btn-bg: var(--brand); --bs-btn-border-color: var(--brand);
            --bs-btn-hover-bg: var(--brand-dark); --bs-btn-hover-border-color: var(--brand-dark);
            --bs-btn-active-bg: var(--brand-dark); --bs-btn-active-border-color: var(--brand-dark);
            --bs-btn-disabled-bg: var(--brand); --bs-btn-disabled-border-color: var(--brand);
        }
        .btn-outline-primary {
            --bs-btn-color: var(--brand); --bs-btn-border-color: var(--brand);
            --bs-btn-hover-bg: var(--brand); --bs-btn-hover-border-color: var(--brand);
            --bs-btn-active-bg: var(--brand-dark); --bs-btn-active-border-color: var(--brand-dark);
        }
        a { color: var(--brand); }

        .hero { background-size: cover; background-position: center; }
        .hero-overlay { background: linear-gradient(90deg, rgba(43,26,10,.88), rgba(43,26,10,.35)); padding: 5rem 0; color: #fff; }
        .hero h1 { font-weight: 700; }

        .book-card { border: 0; border-radius: 14px; box-shadow: 0 2px 10px rgba(80,50,20,.08); transition: transform .15s; }
        .book-card:hover { transform: translateY(-3px); }
        .book-cover { height: 130px; border-radius: 14px 14px 0 0; display: flex; align-items: center;
                      justify-content: center; color: #fff; font-size: 3rem; font-weight: 700; }
        .section-img { width: 100%; height: 100%; min-height: 260px; object-fit: cover; border-radius: 14px; }
        .step-num { width: 34px; height: 34px; border-radius: 50%; background: var(--brand); color: #fff;
                    display: inline-flex; align-items: center; justify-content: center; font-weight: 600; flex: none; }

        .auth-card { max-width: 860px; border-radius: 16px; }
        .auth-img { background-size: cover; background-position: center; min-height: 380px; }
        footer { color: #8a7660; font-size: .875rem; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand py-3">
    <div class="container">
        <a class="navbar-brand" href="/">📚 Perpustakaan Digital</a>
        @auth
            <div class="d-flex align-items-center gap-3">
                @if (auth()->user()->isAdmin())
                    <a class="nav-link-custom" href="{{ route('admin.books.index') }}">Kelola Buku</a>
                    <a class="nav-link-custom" href="{{ route('admin.loans.index') }}">Peminjaman</a>
                @else
                    <a class="nav-link-custom" href="{{ route('catalog.index') }}">Katalog</a>
                    <a class="nav-link-custom" href="{{ route('member.loans.index') }}">Pinjaman Saya</a>
                @endif
                <form action="{{ route('logout') }}" method="POST" class="d-flex align-items-center gap-2 mb-0">
                    @csrf
                    <span class="small text-muted d-none d-md-inline">{{ auth()->user()->name }}</span>
                    <button class="btn btn-sm btn-outline-primary">Keluar</button>
                </form>
            </div>
        @endauth
    </div>
</nav>

@yield('hero')

<main class="container py-4">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @yield('content')
</main>

<footer class="text-center py-4">&copy; {{ date('Y') }} Perpustakaan Digital</footer>
</body>
</html>