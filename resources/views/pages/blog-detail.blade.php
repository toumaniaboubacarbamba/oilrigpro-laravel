@extends('layouts.app')

@section('title', __($post['title']) . ' – Cranium Energy Services')

@section('content')
<main>
    <section class="page-banner ">
        <div class="page-banner-inner">
            <h1>{{ __($post['title']) }}</h1>
        </div>
        <div class="page-banner-line"></div>
        <div class="page-banner-inner">
            <nav class="crumbs" aria-label="Breadcrumb">
                <a href="/">{{ __('Home') }}</a>
                <span class="crumb"><svg width="10" height="10" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true"><path d="M4 2l4 4-4 4"></path></svg><a href="/projects">{{ __('Projects') }}</a></span>
                <span class="crumb"><svg width="10" height="10" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true"><path d="M4 2l4 4-4 4"></path></svg><em>{{ __($post['title']) }}</em></span>
            </nav>
        </div>
    </section>
    <section class="blog-wrap">
        <div class="container">
            <article class="post-single">
                <img class="ps-hero" src="{{ asset($post['image']) }}" alt="{{ __($post['title']) }}"/>
                <div class="ps-meta">
                    <span>{{ $post['date'] }}</span>
                    <i>/</i>
                    <span>{{ __($post['category']) }}</span>
                </div>
                <p>{{ $post['lead'] }}</p>
                <p>Modern energy infrastructure relies on disciplined engineering, continuous monitoring, and strong safety culture across onshore and offshore assets. By combining predictive maintenance with experienced field teams, operators reduce unplanned downtime and maintain consistent production.</p>
                <blockquote class="ps-quote">
                    <p>“Operational excellence in the energy sector begins with rigorous engineering standards and unwavering commitment to safety.”</p>
                    <cite><u></u> Cranium Energy Services Editorial Team</cite>
                </blockquote>
                <h3>{{ __('Key Operational Insights') }}</h3>
                <p>From early site evaluation to commissioning and lifecycle optimization, integrated project workflows improve reliability and cost predictability across complex industrial environments.</p>
            </article>
        </div>
    </section>
</main>
@endsection
