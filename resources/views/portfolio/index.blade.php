@extends('layouts.app')

@section('title', 'Portfolio – Oilrigpro')

@section('content')
<main>
<section class="page-banner "><div class="page-banner-inner"><h1>Portfolio</h1></div><div class="page-banner-line"></div><div class="page-banner-inner"><nav class="crumbs" aria-label="Breadcrumb"><a href="/">Home</a><span class="crumb"><svg width="10" height="10" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true"><path d="M4 2l4 4-4 4"></path></svg><em>Portfolio</em></span></nav></div></section>
<section class="pf-list">
<div class="container pf-grid">
@forelse ($projects as $project)
<div class="reveal pf-card pf-card-delay-{{ $loop->index % 3 }}">
<a class="pf-img" href="{{ route('portfolio.show', $project, false) }}"><img src="{{ $project->image_url }}" alt="{{ $project->title }}"/></a>
<div class="pf-text">
<h4><a href="{{ route('portfolio.show', $project, false) }}">{{ $project->title }}</a></h4>
<span>{{ $project->category }}</span>
</div>
</div>
@empty
<p>Aucun projet pour le moment.</p>
@endforelse
</div>
</section>
</main>
@endsection
