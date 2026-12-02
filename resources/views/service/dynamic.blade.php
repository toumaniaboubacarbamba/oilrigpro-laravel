@extends('layouts.app')

@section('title', $service->title . ' – CES')

@section('content')
<main>
    <section class="page-banner ">
        <div class="page-banner-inner"><h1>{{ $service->title }}</h1></div>
        <div class="page-banner-line"></div>
    </section>
    <section class="svc-detail">
        <div class="container">
            @if ($service->image)
                <img src="{{ $service->image_url }}" alt="{{ $service->title }}" style="width:100%;max-height:600px;object-fit:cover;margin-bottom:32px">
            @endif
            @if ($service->short_description)<p class="lead">{{ $service->short_description }}</p>@endif
            <div>{!! nl2br(e($service->description)) !!}</div>
            @if ($service->features)
                <div class="svc-detail-features">
                    <h2>Domaines d’expertise</h2>
                    <ul>
                        @foreach ($service->features as $feature)
                            <li>{{ $feature }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </section>
</main>
@endsection
