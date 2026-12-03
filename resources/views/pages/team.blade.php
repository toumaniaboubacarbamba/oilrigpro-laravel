@extends('layouts.app')

@section('title', __('Team') . ' – Cranium Energy Services')

@section('content')
<main>
    <section class="page-banner ">
        <div class="page-banner-inner">
            <h1>{{ __('Team') }}</h1>
        </div>
        <div class="page-banner-line"></div>
        <div class="page-banner-inner">
            <nav class="crumbs" aria-label="Breadcrumb">
                <a href="/">{{ __('Home') }}</a>
                <span class="crumb"><svg width="10" height="10" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true"><path d="M4 2l4 4-4 4"></path></svg><em>{{ __('Team') }}</em></span>
            </nav>
        </div>
    </section>
    <section class="team-page">
        <div class="container team-page-grid">
            <div class="reveal " style="transition-delay:0ms">
                <article class="team-card">
                    <a class="team-photo" href="/team/adam-lin"><img src="/assets/images/team/team-adam.webp" alt="Adam Lin"/></a>
                    <h4><a href="/team/adam-lin">Adam Lin</a></h4>
                    <p>{{ __('Executive Officer') }}</p>
                </article>
            </div>
            <div class="reveal " style="transition-delay:100ms">
                <article class="team-card">
                    <a class="team-photo" href="/team/mei-tanaka"><img src="/assets/images/team/team-mei.webp" alt="Mei Tanaka"/></a>
                    <h4><a href="/team/mei-tanaka">Mei Tanaka</a></h4>
                    <p>{{ __('Consultant') }}</p>
                </article>
            </div>
            <div class="reveal " style="transition-delay:200ms">
                <article class="team-card">
                    <a class="team-photo" href="/team/victor-ahmed"><img src="/assets/images/team/team-victor.webp" alt="Victor Ahmed"/></a>
                    <h4><a href="/team/victor-ahmed">Victor Ahmed</a></h4>
                    <p>{{ __('Executive Officer') }}</p>
                </article>
            </div>
            <div class="reveal " style="transition-delay:0ms">
                <article class="team-card">
                    <a class="team-photo" href="/team/carlos-ramirez"><img src="/assets/images/team/team-carlos.webp" alt="Carlos Ramirez"/></a>
                    <h4><a href="/team/carlos-ramirez">Carlos Ramirez</a></h4>
                    <p>{{ __('Manager') }}</p>
                </article>
            </div>
            <div class="reveal " style="transition-delay:100ms">
                <article class="team-card">
                    <a class="team-photo" href="/team/david-morgan"><img src="/assets/images/team/team-david.webp" alt="David Morgan"/></a>
                    <h4><a href="/team/david-morgan">David Morgan</a></h4>
                    <p>{{ __('Operator') }}</p>
                </article>
            </div>
            <div class="reveal " style="transition-delay:200ms">
                <article class="team-card">
                    <a class="team-photo" href="/team/karen-blake"><img src="/assets/images/team/team-karen.webp" alt="Karen Blake"/></a>
                    <h4><a href="/team/karen-blake">Karen Blake</a></h4>
                    <p>{{ __('Manager') }}</p>
                </article>
            </div>
        </div>
    </section>
</main>
@endsection
