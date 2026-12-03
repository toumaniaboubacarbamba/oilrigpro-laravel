@extends('layouts.app')

@section('title', $member['name'] . ' – Cranium Energy Services')

@section('content')
<main>
    <section class="page-banner ">
        <div class="page-banner-inner">
            <h1>{{ $member['name'] }}</h1>
        </div>
        <div class="page-banner-line"></div>
        <div class="page-banner-inner">
            <nav class="crumbs" aria-label="Breadcrumb">
                <a href="/">{{ __('Home') }}</a>
                <span class="crumb"><svg width="10" height="10" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true"><path d="M4 2l4 4-4 4"></path></svg><a href="/team">{{ __('Team') }}</a></span>
                <span class="crumb"><svg width="10" height="10" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true"><path d="M4 2l4 4-4 4"></path></svg><em>{{ $member['name'] }}</em></span>
            </nav>
        </div>
    </section>
    <section class="member">
        <div class="container">
            <div class="member-top">
                <div class="member-card">
                    <span class="member-dept">{{ __($member['department']) }}</span>
                    <h2>{{ $member['name'] }}</h2>
                    <p class="member-role">{{ __($member['role']) }}</p>
                    <p class="member-bio">{{ $member['bio'] }}</p>
                    <div class="member-rate">
                        <div class="rate-num">{{ __('15+ Years Experience') }}</div>
                        <p>{{ __('Leading multidisciplinary teams across offshore and onshore energy developments.') }}</p>
                    </div>
                </div>
                <div class="member-photo">
                    <img src="{{ asset($member['image']) }}" alt="{{ $member['name'] }}"/>
                </div>
                <div class="member-info">
                    <div class="info-box">
                        <h4>{{ __('Expertise') }}</h4>
                        <ul>
                            <li>{{ __('Offshore Operations Management') }}</li>
                            <li>{{ __('HSE & Regulatory Compliance') }}</li>
                            <li>{{ __('Energy Infrastructure Planning') }}</li>
                        </ul>
                    </div>
                    <div class="info-box">
                        <h4>{{ __('Contact Details') }}</h4>
                        <ul>
                            <li class="with-icon">info@ces-ci.com</li>
                            <li class="with-icon">+225 05 96 00 00 00</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection
