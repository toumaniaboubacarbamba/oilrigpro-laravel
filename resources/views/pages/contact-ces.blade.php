@extends('layouts.app')

@section('title', 'Contact – CES')

@section('content')
<main>
    <section class="page-banner"><div class="page-banner-inner"><h1>Contactez-nous</h1></div><div class="page-banner-line"></div></section>
    <section class="contact-info"><div class="container contact-info-grid">
        <div class="reveal ci-card ci-light"><span class="eyebrow">Cranium Energy Services SARL</span><h2>Notre partenaire de confiance</h2><p>Avec l’expertise reconnue de nos partenaires Cranium Engineering et Ofserv Nigeria Limited, CES contribue à la réussite de vos projets grâce à des solutions innovantes et économiquement performantes.</p></div>
        <div class="reveal ci-card ci-dark"><span class="eyebrow">Nous joindre</span><h2>Informations</h2><a class="ci-line" href="mailto:info@ces-ci.com">info@ces-ci.com</a><a class="ci-line" href="tel:+2250596000000">+225 05 96 00 00 00</a><a class="ci-line" href="https://www.ces-ci.com" target="_blank" rel="noopener">www.ces-ci.com</a></div>
        <div class="reveal ci-photo"><img src="/images/ces-contact.png" alt="Service CES"></div>
    </div></section>
    <section class="contact-form-section"><div class="container contact-form-grid">
        <div class="reveal cf-left"><span class="eyebrow">Votre projet</span><h2 class="title-xl">Parlons de vos besoins</h2>
            <form class="cf-form" action="{{ route('contact.store') }}" method="POST">@csrf
                @if (session('success'))<p class="cf-success">{{ session('success') }}</p>@endif
                <label>Votre nom<input type="text" name="name" value="{{ old('name') }}" required></label>
                <label>Votre email<input type="email" name="email" value="{{ old('email') }}" required></label>
                <label>Téléphone<input type="tel" name="phone" value="{{ old('phone') }}"></label>
                <label>Sujet<input type="text" name="subject" value="{{ old('subject') }}"></label>
                <label class="full">Votre message<textarea name="message" rows="5" required>{{ old('message') }}</textarea></label>
                <div class="full"><button type="submit" class="btn btn-primary btn-md">Envoyer</button></div>
            </form>
        </div>
        <div class="reveal cf-map"><iframe title="Carte CES" src="https://www.google.com/maps?q=Abidjan,+Cote+d'Ivoire&amp;output=embed" loading="lazy"></iframe></div>
    </div></section>
</main>
@endsection
