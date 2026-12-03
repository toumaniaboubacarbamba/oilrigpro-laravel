@extends('layouts.app')

@section('title', __($service['title']) . ' – Cranium Energy Services')

@section('content')
<main>
    <section class="page-banner ">
        <div class="page-banner-inner">
            <h1>{{ __($service['title']) }}</h1>
        </div>
        <div class="page-banner-line"></div>
        <div class="page-banner-inner">
            <nav class="crumbs" aria-label="Breadcrumb">
                <a href="/">{{ __('Home') }}</a>
                <span class="crumb"><svg width="10" height="10" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true"><path d="M4 2l4 4-4 4"></path></svg><a href="/service">{{ __('Services') }}</a></span>
                <span class="crumb"><svg width="10" height="10" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true"><path d="M4 2l4 4-4 4"></path></svg><em>{{ __($service['title']) }}</em></span>
            </nav>
        </div>
    </section>
    <section class="svc-detail">
        <div class="container svc-detail-grid ">
            <aside class="svc-side">
                <h4><svg width="16" height="16" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 1.5C10 1.5 4 8.2 4 12.2a6 6 0 0012 0C16 8.2 10 1.5 10 1.5zm-2.2 11a.8.8 0 11-1.6 0c0-1.7 1.2-3.2 2-4.2.3-.4.9-.1.7.4-.5 1.1-1.1 2.3-1.1 3.8z"></path></svg> {{ __('Our Services') }}</h4>
                <ul>
                    @foreach ($services as $itemSlug => $item)
                        <li class="{{ $itemSlug === $slug ? 'on' : '' }}">
                            <span class="side-arrow"><svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true"><path d="M3 13L13 3M5 3h8v8"></path></svg></span>
                            <a href="/service/{{ $itemSlug }}">{{ __($item['short']) }}</a>
                        </li>
                    @endforeach
                </ul>
            </aside>
            <div class="svc-main">
                <img class="svc-hero-img" src="{{ asset($service['image']) }}" alt="{{ __($service['title']) }}"/>
                <h3>{{ __($service['subtitle']) }}</h3>
                <p>{{ __($service['lead']) }}</p>
                <p>{{ __($service['body']) }}</p>
                <div class="steps">
                    <div class="step ">
                        <div class="step-head">
                            <span class="step-n">01 .</span>
                            <h5>{{ __('Exploration & Site Development') }}</h5>
                        </div>
                        <p>{{ __('We conduct detailed geological assessments and site planning to ensure efficient resource extraction and operational readiness from day one.') }}</p>
                    </div>
                    <div class="step rowline">
                        <div class="step-head">
                            <span class="step-n">02 .</span>
                            <h5>{{ __('Offshore Drilling Operations') }}</h5>
                        </div>
                        <p>{{ __('Our advanced drilling solutions are designed to enhance precision, safety, and performance in complex offshore environments.') }}</p>
                    </div>
                    <div class="step ">
                        <div class="step-head">
                            <span class="step-n">03 .</span>
                            <h5>{{ __('Processing Management') }}</h5>
                        </div>
                        <p>{{ __('We optimize hydrocarbon production systems to improve output efficiency while maintaining strict safety and standards.') }}</p>
                    </div>
                    <div class="step ">
                        <div class="step-head">
                            <span class="step-n">04 .</span>
                            <h5>{{ __('Maintenance & Asset Integrity') }}</h5>
                        </div>
                        <p>{{ __('Our preventive maintenance and asset monitoring solutions ensure long-term operational reliability and reduced downtime.') }}</p>
                    </div>
                </div>
                <h3 class="faq-h">{{ __('Frequently Asked Questions') }}</h3>
                <div class="svc-faq">
                    <div class="sf-item open">
                        <button class="sf-head" aria-expanded="true"><span>{{ __('1. What services do you provide for offshore oil rigs?') }}</span><i aria-hidden="true"></i></button>
                        <div class="sf-body">
                            <p>{{ __('We provide drilling support, rig maintenance, production optimization, and operational management services ensuring safe and uninterrupted offshore performance.') }}</p>
                        </div>
                    </div>
                    <div class="sf-item ">
                        <button class="sf-head" aria-expanded="false"><span>{{ __('2. How do you ensure safety on oil rig operations?') }}</span><i aria-hidden="true"></i></button>
                        <div class="sf-body">
                            <p>{{ __('We follow strict international HSE standards, with continuous training, audits and on-site safety supervision.') }}</p>
                        </div>
                    </div>
                    <div class="sf-item ">
                        <button class="sf-head" aria-expanded="false"><span>{{ __('3. Can you manage large-scale offshore drilling projects?') }}</span><i aria-hidden="true"></i></button>
                        <div class="sf-body">
                            <p>{{ __('Absolutely. Our specialists oversee every stage of large offshore drilling projects with precision, control and strict quality standards.') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection
