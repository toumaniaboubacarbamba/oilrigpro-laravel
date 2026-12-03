@extends('layouts.app')

@section('title', __('Testimonial') . ' – Cranium Energy Services')

@section('content')
<main>
    <section class="page-banner ">
        <div class="page-banner-inner">
            <h1>{{ __('Testimonial') }}</h1>
        </div>
        <div class="page-banner-line"></div>
        <div class="page-banner-inner">
            <nav class="crumbs" aria-label="Breadcrumb">
                <a href="/">{{ __('Home') }}</a>
                <span class="crumb"><svg width="10" height="10" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true"><path d="M4 2l4 4-4 4"></path></svg><em>{{ __('Testimonial') }}</em></span>
            </nav>
        </div>
    </section>
    <section class="testi-page">
        <div class="container testi-grid">
            <div class="reveal testi-card" style="transition-delay:0ms">
                <svg width="46" height="46" viewBox="0 0 48 40" fill="currentColor" aria-hidden="true">
                    <path d="M0 40V22C0 9 7 1.500 20 0v8c-6 1-9 4.500-9.500 10H20v22H0zm26 0V22C26 9 33 1.500 46 0v8c-6 1-9 4.500-9.500 10H46v22H26z"></path>
                </svg>
                <p>{{ __('Our organization values long-term partnerships built on trust and measurable results, and this team consistently exceeds expectations. Their deep industry knowledge, advanced technical capabilities, and commitment to quality have strengthened our infrastructure and improved overall operational efficiency. We look forward..') }}</p>
                <img src="/assets/images/testimonials/avatar-kristen.webp" alt="Kristen Stewart"/>
                <h4>Kristen Stewart</h4>
                <span>{{ __('Investor') }}</span>
            </div>
            <div class="reveal testi-card" style="transition-delay:120ms">
                <svg width="46" height="46" viewBox="0 0 48 40" fill="currentColor" aria-hidden="true">
                    <path d="M0 40V22C0 9 7 1.500 20 0v8c-6 1-9 4.500-9.500 10H20v22H0zm26 0V22C26 9 33 1.500 46 0v8c-6 1-9 4.500-9.500 10H46v22H26z"></path>
                </svg>
                <p>{{ __('Managing offshore energy projects requires precision, coordination, and technical strength. This team consistently demonstrates all three. Their structured planning, skilled workforce, and advanced equipment ensured our offshore installation was completed safely and efficiently under challenging conditions.') }}</p>
                <img src="/assets/images/testimonials/avatar-mia.jpg" alt="Mia Hernandez"/>
                <h4>Mia Hernandez</h4>
                <span>{{ __('Customer') }}</span>
            </div>
            <div class="reveal testi-card" style="transition-delay:0ms">
                <svg width="46" height="46" viewBox="0 0 48 40" fill="currentColor" aria-hidden="true">
                    <path d="M0 40V22C0 9 7 1.500 20 0v8c-6 1-9 4.500-9.500 10H20v22H0zm26 0V22C26 9 33 1.500 46 0v8c-6 1-9 4.500-9.500 10H46v22H26z"></path>
                </svg>
                <p>{{ __('Our organization values long-term partnerships built on trust and measurable results, and this team consistently exceeds expectations. Their deep industry knowledge, advanced technical capabilities, and commitment to quality have strengthened our infrastructure and improved overall operational efficiency. We look forward..') }}</p>
                <img src="/assets/images/testimonials/avatar-daniel.webp" alt="Daniel Scott"/>
                <h4>Daniel Scott</h4>
                <span>{{ __('Client') }}</span>
            </div>
            <div class="reveal testi-card" style="transition-delay:120ms">
                <svg width="46" height="46" viewBox="0 0 48 40" fill="currentColor" aria-hidden="true">
                    <path d="M0 40V22C0 9 7 1.500 20 0v8c-6 1-9 4.500-9.500 10H20v22H0zm26 0V22C26 9 33 1.500 46 0v8c-6 1-9 4.500-9.500 10H46v22H26z"></path>
                </svg>
                <p>{{ __('Partnering with this company has been a critical factor in the success of our offshore operations. Their engineering expertise, disciplined project management, and unwavering commitment to safety allowed us to complete complex installations ahead of schedule. The team consistently demonstrates..') }}</p>
                <img src="/assets/images/testimonials/avatar-emma.webp" alt="Emma Watson"/>
                <h4>Emma Watson</h4>
                <span>{{ __('Client') }}</span>
            </div>
        </div>
    </section>
</main>
@endsection
