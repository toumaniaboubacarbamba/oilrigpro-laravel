@extends('layouts.app')

@section('title', 'Nos services – CES')

@section('content')
<main>
    <section class="page-banner"><div class="page-banner-inner"><h1>Nos services</h1></div><div class="page-banner-line"></div></section>
    <section class="services-intro">
        <div class="container">
            <p>Nos domaines d’expertise couvrent la gestion de projets et les services d’ingénierie spécialisée y compris :</p>
        </div>
    </section>
    <section class="svc-list svc-default"><div class="container svc-list-grid">
        @foreach ($services as $index => $service)
            <div class="reveal svc-item"><a class="svc-thumb" href="{{ route('service.detail', $service->slug) }}"><img src="{{ $service->image_url }}" alt="{{ $service->title }}"></a><h4><a href="{{ route('service.detail', $service->slug) }}">{{ $service->title }}</a></h4><p>{{ $service->short_description }}</p><a class="svc-more" href="{{ route('service.detail', $service->slug) }}">En savoir plus</a></div>
        @endforeach
    </div></section>
</main>
@endsection
