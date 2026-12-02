@extends('layouts.app')

@section('title', $project->title . ' – Oilrigpro')

@section('content')
<main>
<section class="page-banner compact">
<div class="page-banner-inner"><h1>{{ $project->title }}</h1></div>
<div class="page-banner-line"></div>
<div class="page-banner-inner">
<nav class="crumbs" aria-label="Breadcrumb">
<a href="/">Home</a>
<span class="crumb"><svg width="10" height="10" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true"><path d="M4 2l4 4-4 4"></path></svg><a href="/portfolio">Portfolio</a></span>
<span class="crumb"><svg width="10" height="10" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true"><path d="M4 2l4 4-4 4"></path></svg><em>{{ $project->title }}</em></span>
</nav>
</div>
</section>

<section class="pf-single">
<div class="container">
@if ($project->image_url)
<img class="pf-hero" src="{{ $project->image_url }}" alt="{{ $project->title }}"/>
@endif

<div class="pf-infos">
<div class="pf-info"><span class="pf-ico"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3.500" y="5" width="17" height="15.500" rx="1.500"></rect><path d="M3.500 10h17M8 3v4M16 3v4"></path></svg></span><div><h5>Date:</h5><p>{{ $project->project_date?->format('F j, Y') }}</p></div></div>
<div class="pf-info"><span class="pf-ico"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="8" r="4"></circle><path d="M4 21c0-4.500 3.600-7 8-7s8 2.500 8 7"></path></svg></span><div><h5>Client:</h5><p>{{ $project->client }}</p></div></div>
<div class="pf-info"><span class="pf-ico"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M3 6.500a1.500 1.500 0 011.500-1.500H10l2 2.500h7.500A1.500 1.500 0 0121 9v9.500a1.500 1.500 0 01-1.500 1.500h-15A1.500 1.500 0 013 18.500z"></path></svg></span><div><h5>Category:</h5><p>{{ $project->category }}</p></div></div>
<div class="pf-info"><span class="pf-ico"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 21s7-6 7-11.500a7 7 0 10-14 0C5 15 12 21 12 21z"></path><circle cx="12" cy="9.500" r="2.500"></circle></svg></span><div><h5>Place:</h5><p>{{ $project->location }}</p></div></div>
<div class="pf-info"><span class="pf-ico"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="7" width="18" height="13" rx="1.500"></rect><path d="M9 7V5a1 1 0 011-1h4a1 1 0 011 1v2M3 13h18"></path></svg></span><div><h5>Service:</h5><p>{{ $project->service }}</p></div></div>
</div>

<h3>Project Overview and Technical Highlights</h3>
@foreach (preg_split('/\R{2,}/', trim((string) $project->description)) as $paragraphe)
@if ($paragraphe !== '')
<p class="pf-p">{{ $paragraphe }}</p>
@endif
@endforeach

@if ($project->quote)
<blockquote class="pf-quote">
<span class="pf-quote-ico"><svg width="22" height="22" viewBox="0 0 48 40" fill="currentColor" aria-hidden="true"><path d="M0 40V22C0 9 7 1.500 20 0v8c-6 1-9 4.500-9.500 10H20v22H0zm26 0V22C26 9 33 1.500 46 0v8c-6 1-9 4.500-9.500 10H46v22H26z"></path></svg></span>
<img src="/images/pf-quote-avatar.webp" alt=""/>
<div>
<p>“{{ $project->quote }}”</p>
@if ($project->quote_author)
<cite>– {{ $project->quote_author }}</cite>
@endif
</div>
</blockquote>
@endif

@if (! empty($project->strengths))
<h4 class="pf-h4">Key Strengths of Our Oil &amp; Gas Expertise</h4>
<ul class="pf-strengths">
@foreach ($project->strengths as $point)
<li><svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M3 8.500l3.200 3L13 4.500"></path></svg> {{ $point }}</li>
@endforeach
</ul>
@endif

@if (! empty($project->gallery_urls))
<div class="pf-gallery">
<h4 class="pf-h4">Project Gallery</h4>
<div class="pf-gallery-grid">
@foreach ($project->gallery_urls as $url)
<a href="{{ $url }}" target="_blank" rel="noopener"><img src="{{ $url }}" alt="{{ $project->title }} – photo {{ $loop->iteration }}" loading="lazy"/></a>
@endforeach
</div>
</div>
@endif

<div class="svc-nav">
@if ($prev)
<a class="prev-btn" href="{{ route('portfolio.show', $prev, false) }}"><svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true"><path d="M13 13L3 3M11 3H3v8"></path></svg> {{ $prev->title }}</a>
@else
<span></span>
@endif
@if ($next)
<a class="prev-btn" href="{{ route('portfolio.show', $next, false) }}">{{ $next->title }} <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true"><path d="M3 13L13 3M5 3h8v8"></path></svg></a>
@else
<span></span>
@endif
</div>
</div>
</section>
</main>
@endsection
