<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.favicon')
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Babarberan Haircuts')</title>
    <meta name="description" content="Babarberan Haircuts - tampil lebih rapi, lebih percaya diri. Walk-in only.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/babarberan.css') }}">
    <link rel="stylesheet" href="{{ asset('css/motion.css') }}">
    <link rel="stylesheet" href="{{ asset('css/glass.css') }}">
</head>
<body>
    @include('partials.public-nav')

    <main>
        @yield('content')
    </main>

    <script src="{{ asset('js/site.js') }}" defer></script>
    <script src="{{ asset('js/motion.js') }}" defer></script>
    <script src="{{ asset('js/katalog.js') }}" defer></script>
    <script src="{{ asset('js/antrian.js') }}" defer></script>
</body>
</html>
