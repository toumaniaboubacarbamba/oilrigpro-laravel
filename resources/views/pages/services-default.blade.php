@extends('layouts.app')

@section('title', __('Services') . ' – Cranium Energy Services')

@section('content')
<main>
    <section class="page-banner ">
        <div class="page-banner-inner">
            <h1>{{ __('Services') }}</h1>
        </div>
        <div class="page-banner-line"></div>
        <div class="page-banner-inner">
            <nav class="crumbs" aria-label="Breadcrumb">
                <a href="/">{{ __('Home') }}</a>
                <span class="crumb"><svg width="10" height="10" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true"><path d="M4 2l4 4-4 4"></path></svg><em>{{ __('Services') }}</em></span>
            </nav>
        </div>
    </section>
    <section class="svc-list svc-default">
        <div class="container svc-list-grid">
            <div class="reveal svc-item" style="transition-delay:0ms">
                <a class="svc-thumb" href="/service/end-to-end-oil-and-gas-solutions"><img src="/assets/images/services/svc-1.webp" alt="{{ __('End-to-End Oil and Gas Solutions') }}"/></a>
                <h4><a href="/service/end-to-end-oil-and-gas-solutions">{{ __('End-to-End Oil and Gas Solutions') }}</a></h4>
                <p>{{ __('We guide projects from opportunity maturation through technical studies, engineering, and delivery.') }}</p>
                <a class="svc-more" href="/service/end-to-end-oil-and-gas-solutions">{{ __('Read More') }} <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M2 8h12M9 3l5 5-5 5"></path></svg></a>
            </div>
            <div class="reveal svc-item" style="transition-delay:100ms">
                <a class="svc-thumb" href="/service/energy-project-planning-and-execution"><img src="/assets/images/services/svc-2.webp" alt="{{ __('Energy Project Planning and Execution') }}"/></a>
                <h4><a href="/service/energy-project-planning-and-execution">{{ __('Energy Project Planning and Execution') }}</a></h4>
                <p>{{ __('Our teams provide studies, technical design, and specialized support throughout energy projects.') }}</p>
                <a class="svc-more" href="/service/energy-project-planning-and-execution">{{ __('Read More') }} <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M2 8h12M9 3l5 5-5 5"></path></svg></a>
            </div>
            <div class="reveal svc-item" style="transition-delay:200ms">
                <a class="svc-thumb" href="/service/oil-and-gas-supply-chain-solutions"><img src="/assets/images/services/svc-3.webp" alt="{{ __('Oil and Gas Supply Chain Solutions') }}"/></a>
                <h4><a href="/service/oil-and-gas-supply-chain-solutions">{{ __('Oil and Gas Supply Chain Solutions') }}</a></h4>
                <p>{{ __('We inspect equipment and assess its integrity to identify defects and plan targeted interventions.') }}</p>
                <a class="svc-more" href="/service/oil-and-gas-supply-chain-solutions">{{ __('Read More') }} <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M2 8h12M9 3l5 5-5 5"></path></svg></a>
            </div>
            <div class="reveal svc-item" style="transition-delay:0ms">
                <a class="svc-thumb" href="/service/offshore-oil-and-gas-support-services"><img src="/assets/images/services/svc-4.webp" alt="{{ __('Offshore Oil and Gas Support Services') }}"/></a>
                <h4><a href="/service/offshore-oil-and-gas-support-services">{{ __('Offshore Oil and Gas Support Services') }}</a></h4>
                <p>{{ __('We inspect facilities and infrastructure to detect anomalies and prioritize maintenance work.') }}</p>
                <a class="svc-more" href="/service/offshore-oil-and-gas-support-services">{{ __('Read More') }} <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M2 8h12M9 3l5 5-5 5"></path></svg></a>
            </div>
            <div class="reveal svc-item" style="transition-delay:100ms">
                <a class="svc-thumb" href="/service/field-engineering-and-technical-support"><img src="/assets/images/services/svc-5.webp" alt="{{ __('Field Engineering and Technical Support') }}"/></a>
                <h4><a href="/service/field-engineering-and-technical-support">{{ __('Field Engineering and Technical Support') }}</a></h4>
                <p>{{ __('Our ROVs and UAVs inspect underwater and aerial assets, with services approved by classification bodies.') }}</p>
                <a class="svc-more" href="/service/field-engineering-and-technical-support">{{ __('Read More') }} <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M2 8h12M9 3l5 5-5 5"></path></svg></a>
            </div>
            <div class="reveal svc-item" style="transition-delay:200ms">
                <a class="svc-thumb" href="/service/oil-and-gas-safety-compliance-services"><img src="/assets/images/services/svc-6.webp" alt="{{ __('Oil and Gas Safety Compliance Services') }}"/></a>
                <h4><a href="/service/oil-and-gas-safety-compliance-services">{{ __('Oil and Gas Safety Compliance Services') }}</a></h4>
                <p>{{ __('We manage flanges and hot bolting work using procedures suited to the assemblies concerned.') }}</p>
                <a class="svc-more" href="/service/oil-and-gas-safety-compliance-services">{{ __('Read More') }} <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M2 8h12M9 3l5 5-5 5"></path></svg></a>
            </div>
        </div>
    </section>
</main>
@endsection
