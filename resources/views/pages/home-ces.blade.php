@extends('layouts.app')

@section('title', 'CES – Cranium Energy Services')

@section('content')
<main>
    <section class="hero" data-hero="true">
        @forelse ($slides as $index => $slide)
            <div class="hero-slide {{ $index === 0 ? 'active' : '' }}" style="background-image:url('{{ $slide->image_url }}')">
                <div class="hero-overlay"></div>
                <div class="hero-content">
                    <p class="hero-eyebrow">{{ $slide->eyebrow }}</p>
                    <h1>{{ $slide->title }}</h1>
                    <a href="{{ $slide->button_url ?: '/contact' }}" class="btn btn-primary btn-lg">{{ $slide->button_text ?: 'Nous contacter' }}</a>
                </div>
            </div>
        @empty
            <div class="hero-slide active" style="background-image:url('/images/ces-hero-1.png')">
                <div class="hero-overlay"></div>
                <div class="hero-content">
                    <p class="hero-eyebrow">Le fleuron ivoirien de l’industrie énergétique</p>
                    <h1>L’excellence locale au service de l’énergie</h1>
                    <a href="/contact" class="btn btn-primary btn-lg">Nous contacter</a>
                </div>
            </div>
        @endforelse
        @if ($slides->count() > 1)
            <div class="hero-dots">
                @foreach ($slides as $index => $slide)
                    <button class="{{ $index === 0 ? 'on' : '' }}" aria-label="Slide {{ $index + 1 }}"></button>
                @endforeach
            </div>
        @endif
    </section>

    <section class="partners">
        <div class="partners-row">
            @foreach ($partners as $partner)
                <div class="partner"><strong>{{ $partner->name }}</strong></div>
            @endforeach
        </div>
    </section>

    <section class="about">
        <div class="container about-grid">
            <div class="reveal about-left"><span class="eyebrow">À propos de CES</span><h2 class="title-xl">Un partenaire intégré au service de l’industrie énergétique</h2></div>
            <div class="reveal about-mid">
                <p class="about-intro">Cranium Energy Services SARL (CES) est une société ivoirienne intégrée dédiée aux services d’ingénierie spécialisés et aux services connexes dans les secteurs en amont, intermédiaire et aval de l’industrie de l’énergie.</p>
                <h4 class="about-sub">Notre vision</h4>
                <p>Incarner l’excellence du contenu local dans l’industrie ivoirienne des hydrocarbures.</p>
                <ul class="about-list">
                    <li>Accélérer le développement des champs</li>
                    <li>Optimiser la valeur et réduire les coûts</li>
                    <li>Promouvoir la sécurité, la qualité et la durabilité</li>
                </ul>
            </div>
            <div class="reveal about-right"><img class="about-worker" src="/images/ces-about-home.png" alt="Expert énergétique CES"><a href="/about" class="btn btn-primary btn-md">Découvrir CES</a></div>
        </div>
    </section>

    <section class="services">
        <div class="container services-grid">
            @foreach ($services as $index => $service)
                <div class="reveal svc-cell">
                    @if ($index % 2 === 0)
                        <div class="svc-card"><h4>{{ $service->title }}</h4><hr><p>{{ $service->short_description }}</p><a class="svc-arrow" href="{{ route('service.detail', $service->slug) }}" aria-label="{{ $service->title }}">→</a></div>
                    @else
                        <div class="svc-pic"><img src="{{ $service->image_url }}" alt="{{ $service->title }}"></div>
                    @endif
                </div>
            @endforeach
        </div>
    </section>

    <section class="outreach">
        <div class="container outreach-grid">
            <div class="reveal outreach-left"><span class="eyebrow">Notre mission</span><h2 class="title-xl">Maximiser la création de valeur en Côte d’Ivoire</h2><p>CES soutient et accélère le développement du capital humain ivoirien conformément aux lois et réglementations sur le contenu local dans le secteur pétrolier et gazier.</p></div>
            <div class="reveal outreach-right">
                <h3>Nos engagements stratégiques</h3>
                <ul class="about-list">
                    <li>Devenir une entreprise majoritairement ivoirienne</li>
                    <li>Devenir leader dans nos domaines de compétence</li>
                    <li>Transférer progressivement les compétences et technologies</li>
                    <li>Favoriser les sous-traitants ivoiriens</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="faq">
        <div class="container faq-wrap"><span class="eyebrow">Excellence opérationnelle</span><h2 class="title-xl light">Qualité, sécurité et durabilité</h2>
            <div class="faq-list">
                @foreach ($faqs as $index => $faq)
                    <div class="faq-item {{ $index === 0 ? 'open' : '' }}"><button class="faq-head" aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"><span class="faq-num">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}.</span><span class="faq-q">{{ $faq->question }}</span><span class="faq-icon"></span></button><div class="faq-body"><p>{{ $faq->answer }}</p></div></div>
                @endforeach
            </div>
        </div>
    </section>
</main>
@endsection
