@extends('layouts.app')

@section('title', 'Nos engagements – CES')

@section('content')
<main>
    <section class="page-banner">
        <div class="page-banner-inner"><h1>Nos engagements</h1></div>
        <div class="page-banner-line"></div>
    </section>

    <section class="outreach">
        <div class="container outreach-grid">
            <div class="reveal outreach-left">
                <span class="eyebrow">Excellence opérationnelle</span>
                <h2 class="title-xl">L’excellence au cœur de nos processus</h2>
                <p>CES s’engage à poursuivre les plus hauts standards d’excellence dans l’ensemble de ses processus opérationnels. Notre politique est d’adhérer aux normes éthiques les plus strictes et de se conformer à toutes les lois et réglementations en vigueur dans nos zones d’intervention.</p>
                <blockquote>« Dans un monde rempli de cailloux, nous osons être un diamant »</blockquote>
            </div>

            <div class="reveal outreach-right">
                <h3>Nos engagements concrets</h3>
                <ul class="about-list">
                    <li>Conduire toutes nos opérations selon des pratiques de travail sûres</li>
                    <li>Minimiser les risques pour nos collaborateurs, nos communautés et l’environnement</li>
                    <li>Mettre en œuvre des programmes, des formations et des contrôles internes</li>
                    <li>Atteindre, puis dépasser systématiquement les objectifs fixés</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="services plain">
        <div class="container">
            <div class="reveal" style="margin-bottom:28px">
                <span class="eyebrow">Nos référentiels</span>
                <h2 class="title-xl">Des normes internationales exigeantes</h2>
            </div>

            <div class="services-grid">
                <div class="reveal svc-cell">
                    <div class="svc-card">
                        <h4>ISO 9001</h4>
                        <hr>
                        <p>Norme relative au Système de Management de la Qualité.</p>
                    </div>
                </div>
                <div class="reveal svc-cell">
                    <div class="svc-card">
                        <h4>ISO 14001</h4>
                        <hr>
                        <p>Norme relative au Système de Management Environnemental.</p>
                    </div>
                </div>
                <div class="reveal svc-cell">
                    <div class="svc-card">
                        <h4>OHSAS 18001</h4>
                        <hr>
                        <p>Norme relative au Système de Management de la Santé et de la Sécurité au Travail.</p>
                    </div>
                </div>
                <div class="reveal svc-cell">
                    <div class="svc-card">
                        <h4>OEPIMS</h4>
                        <hr>
                        <p>Système Intégré de Management de l’Excellence Opérationnelle et de la Performance.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="outreach">
        <div class="container outreach-grid">
            <div class="reveal outreach-left">
                <span class="eyebrow">OEPIMS</span>
                <h2 class="title-xl">Assurer la conformité et dépasser les attentes</h2>
            </div>
            <div class="reveal outreach-right">
                <p>Nos activités sont régies par un Système Intégré de Management de l’Excellence Opérationnelle et de la Performance (OEPIMS), conçu pour :</p>
                <ul class="about-list">
                    <li>Assurer la conformité aux standards internationaux et nationaux</li>
                    <li>Respecter les normes du Système Intégré de Management QSHE de Cranium</li>
                    <li>Garantir que nous atteignons, voire dépassons systématiquement les attentes de nos clients</li>
                </ul>
            </div>
        </div>
    </section>
</main>
@endsection
