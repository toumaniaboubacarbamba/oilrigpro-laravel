@extends('layouts.app')

@section('title', 'FAQ – Cranium Energy Services')

@section('content')
<main>
    <section class="page-banner ">
        <div class="page-banner-inner">
            <h1>FAQ</h1>
        </div>
        <div class="page-banner-line"></div>
        <div class="page-banner-inner">
            <nav class="crumbs" aria-label="Breadcrumb">
                <a href="/">{{ __('Home') }}</a>
                <span class="crumb"><svg width="10" height="10" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true"><path d="M4 2l4 4-4 4"></path></svg><em>FAQ</em></span>
            </nav>
        </div>
    </section>
    <section class="contact-info">
        <div class="container contact-info-grid">
            <div class="reveal ci-card ci-light" style="transition-delay:0ms">
                <span class="eyebrow">{{ __('Location') }}</span>
                <h2>{{ __('Find Us') }}</h2>
                <p>132, Tic St, Kingston Mark, New York 12401, United States of America.</p>
                <div class="ci-social">
                    <a href="#" aria-label="Facebook"><svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M13.5 22v-8.2h2.8l.5-3.3h-3.3V8.4c0-1 .4-1.7 1.8-1.7h1.6V3.8c-.3 0-1.3-.2-2.5-.2-2.5 0-4.2 1.5-4.2 4.3v2.6H7.4v3.3h2.8V22h3.3z"></path></svg></a>
                    <a href="#" aria-label="Twitter"><svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M22 5.9c-.7.3-1.5.5-2.4.6.9-.5 1.500-1.300 1.800-2.300-.8.500-1.700.8-2.600 1-.8-.8-1.800-1.300-3-1.300-2.300 0-4.100 1.800-4.100 4.100 0 .3 0 .6.1.9-3.400-.2-6.400-1.800-8.400-4.300-.4.600-.6 1.300-.6 2.100 0 1.400.7 2.700 1.800 3.400-.7 0-1.300-.2-1.800-.5v.1c0 2 1.400 3.600 3.300 4-.3.1-.7.1-1.100.1-.3 0-.5 0-.8-.1.5 1.600 2 2.800 3.800 2.900-1.400 1.100-3.200 1.800-5.100 1.800-.3 0-.7 0-1-.1 1.800 1.200 4 1.800 6.300 1.800 7.500 0 11.700-6.200 11.700-11.700v-.5c.8-.6 1.500-1.300 2.100-2.100z"></path></svg></a>
                    <a href="#" aria-label="Youtube"><svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21.6 7.2a2.5 2.5 0 00-1.8-1.8C18.2 5 12 5 12 5s-6.2 0-7.8.4A2.5 2.5 0 002.4 7.2C2 8.8 2 12 2 12s0 3.2.4 4.8a2.5 2.5 0 001.8 1.8C5.8 19 12 19 12 19s6.2 0 7.8-.4a2.5 2.5 0 001.8-1.8c.4-1.6.4-4.8.4-4.8s0-3.2-.4-4.8zM10 15V9l5.2 3L10 15z"></path></svg></a>
                    <a href="#" aria-label="WordPress"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><circle cx="12" cy="12" r="9.5"></circle><path d="M5.500 8.500l4.200 11M9.500 8h6M12.200 12.500l3.300 8M15.500 8l3 8.500"></path></svg></a>
                </div>
            </div>
            <div class="reveal ci-card ci-dark" style="transition-delay:120ms">
                <span class="eyebrow">{{ __('We Are Here') }}</span>
                <h2>{{ __('We Are Here') }}</h2>
                <a href="tel:+2250596000000" class="ci-line"><svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6.600 10.800a15.100 15.100 0 006.600 6.600l2.200-2.200c.3-.3.700-.4 1-.2 1.100.4 2.300.6 3.600.6.600 0 1 .4 1 1V20c0 .6-.4 1-1 1C10.600 21 3 13.400 3 4c0-.6.4-1 1-1h3.500c.6 0 1 .4 1 1 0 1.300.2 2.500.6 3.600.1.300 0 .7-.2 1l-2.300 2.200z"></path></svg> <span>+225 05 96 00 00 00</span></a>
                <a href="mailto:info@ces-ci.com" class="ci-line"><svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M3 5h18a1 1 0 011 1v.5l-10 6.500L2 6.500V6a1 1 0 011-1zm-1 4l10 6.500L22 9v9a1 1 0 01-1 1H3a1 1 0 01-1-1V9z"></path></svg> <span>info@ces-ci.com</span></a>
            </div>
            <div class="reveal ci-photo" style="transition-delay:240ms">
                <img src="/assets/images/faq/faq-truck.webp" alt="Camion-citerne"/>
            </div>
        </div>
    </section>
    <section class="faq">
        <div class="container faq-wrap">
            <span class="eyebrow">{{ __('Faq') }}</span>
            <h2 class="title-xl light">{{ __('Your Oil Questions, Our Answers') }}</h2>
            <div class="faq-list">
                <div class="faq-item open">
                    <button class="faq-head" aria-expanded="true"><span class="faq-num">01.</span><span class="faq-q">{{ __('Clearing Doubts About Oil Production') }}</span><span class="faq-icon" aria-hidden="true"></span></button>
                    <div class="faq-body">
                        <p>{{ __('We ensure transparent operations, advanced technology, and responsible production practices to maintain efficiency, environmental care, and long-term sustainability.') }}</p>
                    </div>
                </div>
                <div class="faq-item ">
                    <button class="faq-head" aria-expanded="false"><span class="faq-num">02.</span><span class="faq-q">{{ __('What services do you offer?') }}</span><span class="faq-icon" aria-hidden="true"></span></button>
                    <div class="faq-body">
                        <p>{{ __('We cover exploration, drilling, field development, pipeline operations and integrated engineering across onshore and offshore projects.') }}</p>
                    </div>
                </div>
                <div class="faq-item ">
                    <button class="faq-head" aria-expanded="false"><span class="faq-num">03.</span><span class="faq-q">{{ __('Do you handle offshore projects?') }}</span><span class="faq-icon" aria-hidden="true"></span></button>
                    <div class="faq-body">
                        <p>{{ __('Yes. Our teams operate offshore platforms worldwide with dedicated safety, logistics and engineering support.') }}</p>
                    </div>
                </div>
                <div class="faq-item ">
                    <button class="faq-head" aria-expanded="false"><span class="faq-num">04.</span><span class="faq-q">{{ __('What safety standards do you follow?') }}</span><span class="faq-icon" aria-hidden="true"></span></button>
                    <div class="faq-body">
                        <p>{{ __('We follow strict international HSE standards, with continuous training, audits and on-site safety supervision.') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection
