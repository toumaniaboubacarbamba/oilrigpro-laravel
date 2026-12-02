@extends('layouts.app')

@section('title', 'FAQ – CES')

@section('content')
<main>
    <section class="page-banner"><div class="page-banner-inner"><h1>Questions fréquentes</h1></div><div class="page-banner-line"></div></section>
    <section class="faq"><div class="container faq-wrap"><span class="eyebrow">FAQ</span><h2 class="title-xl light">Vos questions, nos réponses</h2><div class="faq-list">
        @foreach ($faqs as $index => $faq)
            <div class="faq-item {{ $index === 0 ? 'open' : '' }}"><button class="faq-head" aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"><span class="faq-num">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}.</span><span class="faq-q">{{ $faq->question }}</span><span class="faq-icon"></span></button><div class="faq-body"><p>{{ $faq->answer }}</p></div></div>
        @endforeach
    </div></div></section>
</main>
@endsection
