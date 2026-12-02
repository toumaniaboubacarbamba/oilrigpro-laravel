@extends('layouts.app')

@section('title', 'À propos – CES')

@section('content')
<main>
    <section class="page-banner"><div class="page-banner-inner"><h1>À propos de CES</h1></div><div class="page-banner-line"></div></section>
    <section class="about"><div class="container about-grid">
        <div class="reveal about-left"><span class="eyebrow">Cranium Energy Services SARL</span><h2 class="title-xl">Le fleuron ivoirien de l’industrie énergétique</h2></div>
        <div class="reveal about-mid"><p class="about-intro">CES est une société ivoirienne intégrée organisée pour fournir des services d’ingénierie spécialisés et des services connexes aux clients opérant dans les secteurs en amont, intermédiaire et aval de l’industrie de l’énergie.</p><p>Notre stratégie repose sur l’accélération du développement des champs et l’amélioration de l’efficacité opérationnelle pour nos clients.</p><h4 class="about-sub">Notre vision</h4><p>Être le modèle de soutien au contenu local dans l’industrie pétrolière en Côte d’Ivoire.</p></div>
        <div class="reveal about-right"><img class="about-worker" src="/images/ces-about.png" alt="Expert CES"></div>
    </div></section>

    <section class="outreach outreach-before-visual"><div class="container outreach-grid">
        <div class="reveal outreach-left"><span class="eyebrow">Engagement d’excellence</span><h2 class="title-xl">Une culture forte de sécurité et de conformité</h2><p>CES adhère aux normes éthiques les plus strictes et se conforme aux lois et réglementations en vigueur dans ses zones d’intervention.</p></div>
        <div class="reveal outreach-right"><ul class="about-list"><li>ISO 9001 — Management de la qualité</li><li>ISO 14001 — Management environnemental</li><li>OHSAS 18001 — Santé et sécurité au travail</li><li>OEPIMS — Performance opérationnelle et excellence</li></ul></div>
    </div></section>

    <section class="outreach outreach-visual">
        <div class="container outreach-grid">
            <div class="reveal ces-excellence-image"><img src="/images/ces-excellence.png" alt="Engagement d’excellence CES"></div>
        </div>
    </section>

    <section class="outreach outreach-after-visual"><div class="container outreach-grid">
        <div class="reveal outreach-left"><span class="eyebrow">Développement durable</span><h2 class="title-xl">Des principes ESG au cœur de nos opérations</h2><p>Nous créons une valeur durable pour nos parties prenantes tout en ayant un impact positif sur les communautés que nous servons.</p></div>
        <div class="reveal outreach-right"><ul class="about-list"><li>Diversité, équité et inclusion</li><li>Pratiques de travail équitables</li><li>Dialogue transparent avec les parties prenantes</li><li>Gouvernance éthique et conformité rigoureuse</li></ul></div>
    </div></section>
</main>
@endsection
