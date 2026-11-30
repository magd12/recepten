@props(['title' => 'Smaakmakers'])

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
</head>
<body>
    <header>
        <h1>Smaakmakers</h1>
        <nav>
            <a href="/">Home</a>
            <a href="/cuisines">Keukens</a>
            <a href="/recipes">Recepten</a>
        </nav>
        <hr>
    </header>

    <main>
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        {{ $slot }}
    </main>

    <hr>
    <footer>
        <p>&copy; {{ date('Y') }} Smaakmakers</p>
    </footer>
</body>
</html>
