@php
$chemin = '/' . ltrim(request()->path(), '/');
$accueil = $chemin === '/';
$actif = fn (array $prefixes) => collect($prefixes)->contains(
    fn ($p) => $chemin === $p || str_starts_with($chemin, $p . '/')
);
@endphp
<header class="site-header">
    <div class="header-inner">
        <a class="logo" href="/" aria-label="Cranium Energy Services"><img src="{{ asset('images/ces-logo.jpeg') }}" alt="Cranium Energy Services SARL"></a>
        <nav class="main-nav">
            <ul>
                <li class="{{ $accueil ? 'active ' : '' }}"><a href="/">Accueil</a></li>
                <li class="{{ $actif(['/about', '/faq', '/testimonial', '/contact']) ? 'active ' : '' }}">
                    <a href="#">Entreprise <svg width="10" height="10" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true"><path d="M2 4l4 4 4-4"></path></svg></a>
                    <ul class="sub-menu">
                        <li><a href="/about">À propos</a></li>
                        <li><a href="/faq">FAQ</a></li>
                        <li><a href="/testimonial">Nos engagements</a></li>
                        <li><a href="/contact">Contact</a></li>
                    </ul>
                </li>
                <li class="{{ $actif(['/service']) ? 'active ' : '' }}"><a href="/service">Nos services</a></li>
                <li class="{{ $actif(['/team']) ? 'active ' : '' }}"><a href="/team">Équipe</a></li>
                <li class="{{ $actif(['/blog']) ? 'active ' : '' }}"><a href="/blog">Actualités</a></li>
            </ul>
        </nav>
        <div class="header-actions">
            <a class="btn btn-primary btn-sm" href="/contact">Nous contacter</a>
            <button class="burger" aria-label="Menu"><span></span><span></span><span></span></button>
        </div>
    </div>
</header>
