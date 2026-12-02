@extends('layouts.app')

@section('title', $member->name . ' – Oilrigpro')

@section('content')
<main>
    <section class="page-banner ">
        <div class="page-banner-inner"><h1>{{ $member->name }}</h1></div>
        <div class="page-banner-line"></div>
    </section>
    <section class="team-detail">
        <div class="container">
            @if ($member->photo)
                <img src="{{ $member->photo_url }}" alt="{{ $member->name }}" style="width:280px;height:340px;object-fit:cover;margin-right:32px">
            @endif
            <h2>{{ $member->name }}</h2>
            @if ($member->position)<p><strong>{{ $member->position }}</strong></p>@endif
            @if ($member->bio)<div>{!! nl2br(e($member->bio)) !!}</div>@endif
        </div>
    </section>
</main>
@endsection
