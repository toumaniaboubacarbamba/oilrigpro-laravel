@extends('layouts.app')

@section('title', $post->title . ' – CES')

@section('content')
<main>
    <section class="page-banner ">
        <div class="page-banner-inner"><h1>{{ $post->title }}</h1></div>
        <div class="page-banner-line"></div>
    </section>
    <section class="blog-detail">
        <div class="container">
            @if ($post->featured_image)
                <img src="{{ $post->featured_image_url }}" alt="{{ $post->title }}" style="width:100%;max-height:600px;object-fit:cover;margin-bottom:32px">
            @endif
            @if ($post->excerpt)<p class="lead">{{ $post->excerpt }}</p>@endif
            <div>{!! nl2br(e($post->content)) !!}</div>
        </div>
    </section>
</main>
@endsection
