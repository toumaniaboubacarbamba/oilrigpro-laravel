@php
    $chemin = '/' . ltrim(request()->path(), '/');
    $accueil = $chemin === '/';
    $locale = app()->getLocale();
    $actif = fn (array $prefixes) => collect($prefixes)->contains(
        fn ($p) => $chemin === $p || str_starts_with($chemin, $p . '/')
    );
@endphp
<header class="site-header">
    <div class="header-inner">
        <a class="logo" href="/" aria-label="Cranium Energy Services">
            <img src="{{ asset('assets/images/layout/craniumenergie.jpeg') }}" alt="Cranium Energy Services"/>
        </a>
        <nav class="main-nav">
            <ul>
                <li class="{{ $accueil ? 'active' : '' }}"><a href="/">{{ __('Home') }}</a></li>
                <li class="{{ $actif(['/about']) ? 'active' : '' }}"><a href="/about">{{ __('About us') }}</a></li>
                <li class="{{ $actif(['/service']) ? 'active' : '' }}">
                    <a href="/service">{{ __('Services') }} <svg width="10" height="10" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true"><path d="M2 4l4 4 4-4"></path></svg></a>
                    <ul class="sub-menu">
                        <li><a href="/service/end-to-end-oil-and-gas-solutions">{{ __('End-to-End Oil and Gas') }}</a></li>
                        <li><a href="/service/energy-project-planning-and-execution">{{ __('Energy Project Planning') }}</a></li>
                        <li><a href="/service/oil-and-gas-supply-chain-solutions">{{ __('Oil and Gas Supply Chain') }}</a></li>
                        <li><a href="/service/offshore-oil-and-gas-support-services">{{ __('Offshore Oil and Gas') }}</a></li>
                        <li><a href="/service/field-engineering-and-technical-support">{{ __('Field Engineering') }}</a></li>
                    </ul>
                </li>
                <li class="{{ $actif(['/projects', '/blog']) ? 'active' : '' }}"><a href="/projects">{{ __('Projects') }}</a></li>
                <li class="{{ $actif(['/contact']) ? 'active' : '' }}"><a href="/contact">{{ __('Contact') }}</a></li>
            </ul>
        </nav>
        <div class="header-actions">
            <button class="search-btn" type="button" aria-label="{{ __('Search') }}"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="6.5"></circle><path d="M16 16l5 5"></path></svg></button>
            <a class="btn btn-primary btn-sm" href="/contact">{{ __('Get In Touch') }} <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="3.2"></circle><path d="M12 2.5v2.6M12 18.9v2.6M4.6 4.6l1.8 1.8M17.6 17.6l1.8 1.8M2.5 12h2.6M18.9 12h2.6M4.6 19.4l1.8-1.8M17.6 6.4l1.8-1.8"></path></svg></a>
            <div class="lang-switch" role="group" aria-label="{{ __('Language') }}">
                <a href="{{ route('lang.switch', 'fr', false) }}" data-locale="fr" class="{{ $locale === 'fr' ? 'active' : '' }}" hreflang="fr">FR</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('lang.switch', 'en', false) }}" data-locale="en" class="{{ $locale === 'en' ? 'active' : '' }}" hreflang="en">EN</a>
            </div>
            <button class="burger" type="button" aria-label="{{ __('Menu') }}"><span></span><span></span><span></span></button>
        </div>
    </div>
</header>
