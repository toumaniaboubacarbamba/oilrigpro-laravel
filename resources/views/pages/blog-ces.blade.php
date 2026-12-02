@extends('layouts.app')

@section('title', 'Actualités – CES')

@section('content')
<main>
    <section class="page-banner"><div class="page-banner-inner"><h1>Actualités</h1></div><div class="page-banner-line"></div></section>
    <section class="blog-wrap"><div class="container blog-layout"><div class="blog-main">
        @foreach ($posts as $post)
            <article class="bp-card"><div class="bp-meta"><span>{{ optional($post->published_at)->format('d/m/Y') }}</span><i>/</i><span>{{ $post->category }}</span></div><h3 class="cap"><a href="{{ route('blog.detail', $post->slug) }}">{{ $post->title }}</a></h3><p>{{ $post->excerpt }}</p><a class="bp-more" href="{{ route('blog.detail', $post->slug) }}">Lire la suite</a></article>
        @endforeach
    </div></div></section>
</main>
@endsection
