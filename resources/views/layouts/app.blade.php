<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'CES – Cranium Energy Services')</title>
    <meta name="description" content="Cranium Energy Services SARL, fleuron ivoirien de l’industrie énergétique.">
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" href="{{ asset('images/ces-logo.jpeg') }}" type="image/jpeg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Agdasima:wght@400;700&family=Inter:wght@400;500;600;700&family=Montserrat:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
</head>
<body>
    <div class="cursor-ring" aria-hidden="true"></div>
    <div class="cursor-dot" aria-hidden="true"></div>

    @include('partials.header')

    @yield('content')

    @include('partials.footer')

    <button class="scroll-top" aria-label="Retour en haut"><svg width="16" height="18" viewBox="0 0 16 18" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M8 17V2M2 7.5L8 1.5l6 6"></path></svg></button>

    <script src="{{ asset('js/oilrigpro.js') }}" defer></script>
</body>
</html>
