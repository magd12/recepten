@props(['title' => 'Smaakmakers'])

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wdth,wght@62..125,400..900&family=Newsreader:ital,opsz,wght@1,6..72,400..500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header class="site-header">
        <div class="stripe"></div>
        <div class="container nav">
            <a href="/" class="brand">Smaak<span>makers</span></a>
            <nav class="nav-links">
                <a href="/" class="{{ request()->is('/') ? 'active' : '' }}">Home</a>
                <a href="/cuisines" class="{{ request()->is('cuisines*') ? 'active' : '' }}">Keukens</a>
                <a href="/recipes" class="{{ request()->is('recipes*') ? 'active' : '' }}">Recepten</a>
            </nav>
        </div>
    </header>

    <main class="container page">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        {{ $slot }}
    </main>

    <footer class="site-footer">
        <div class="container footer-inner">
            <p class="footer-big">Goedkoop.<br>Snel. Lekker.</p>
            <p class="footer-small">&copy; {{ date('Y') }} Smaakmakers</p>
        </div>
        <div class="stripe"></div>
    </footer>
</body>
</html>
