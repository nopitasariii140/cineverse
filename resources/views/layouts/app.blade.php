<!doctype html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'CineVerse') | TV Series Explorer</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/cineverse.css') }}">
</head>
<body class="d-flex flex-column min-vh-100">
    <header class="site-header">
        <nav class="navbar container py-3">
            <a href="{{ route('serial.index') }}" class="navbar-brand d-flex align-items-center gap-2 m-0" aria-label="CineVerse beranda">
                <span class="brand-icon" aria-hidden="true">▶</span><span>Cine<span class="accent">Verse</span></span>
            </a>
            <span class="nav-label">TV SERIES EXPLORER</span>
        </nav>
    </header>
    <main class="container py-4 py-lg-5 flex-grow-1" id="main">
        @yield('content')
    </main>
    <footer class="site-footer mt-4">
        <div class="container py-4 d-flex flex-column flex-md-row justify-content-between gap-2">
            <div><strong>CineVerse</strong><span class="text-secondary small ms-2">Proyek Praktikum Web Service</span></div>
            <div class="small text-secondary">Sumber data: <a href="https://www.tvmaze.com/" target="_blank" rel="noopener noreferrer">TVmaze</a> · Lisensi <a href="https://creativecommons.org/licenses/by-sa/4.0/" target="_blank" rel="noopener noreferrer">CC BY-SA 4.0</a>.<br>Data diolah untuk aplikasi latihan.</div>
        </div>
    </footer>
</body>
</html>
