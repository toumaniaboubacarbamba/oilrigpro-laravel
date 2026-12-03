@extends('layouts.app')

@section('title', __('About us') . ' – Cranium Energy Services')

@section('content')
<main>
    <section class="page-banner ">
        <div class="page-banner-inner">
            <h1>{{ __('About us') }}</h1>
        </div>
        <div class="page-banner-line"></div>
        <div class="page-banner-inner">
            <nav class="crumbs" aria-label="Breadcrumb">
                <a href="/">{{ __('Home') }}</a>
                <span class="crumb"><svg width="10" height="10" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true"><path d="M4 2l4 4-4 4"></path></svg><em>{{ __('About us') }}</em></span>
            </nav>
        </div>
    </section>
    <section class="about">
        <div class="container about-grid">
            <div class="reveal about-left" style="transition-delay:0ms">
                <span class="eyebrow">{{ __('About Us') }}</span>
                <h2 class="title-xl">{{ __('Projects Completed & Field Professionals') }}</h2>
                <img class="about-tank" src="/assets/images/about/about-tank.webp" alt="{{ __('Storage Tank') }}"/>
            </div>
            <div class="reveal about-mid" style="transition-delay:120ms">
                <p class="about-intro">{{ __('Cranium Energy Services SARL (CES) is an integrated Ivorian company structured to deliver specialized engineering and related services across the energy value chain.') }}</p>
                <h4 class="about-sub">{{ __('Dedicated to Excellence in Oil and Gas Service') }}</h4>
                <ul class="about-list">
                    <li>{{ __('Safety is at the core of everything we do') }}</li>
                    <li>{{ __('Our team of skilled engineers and technical') }}</li>
                    <li>{{ __('We adhere to rigorous quality control') }}</li>
                </ul>
                <div class="about-stats">
                    <div class="badge">
                        <img src="/assets/images/about/badge.webp" alt=""/>
                        <span>{{ __('50+ Employes') }}</span>
                    </div>
                    <div class="stat">
                        <h3><span data-count="57" data-duration="2000" data-suffix="+">0+</span></h3>
                        <h5>{{ __('Active Fields') }}</h5>
                    </div>
                </div>
            </div>
            <div class="reveal about-right" style="transition-delay:240ms">
                <img class="about-worker" src="/assets/images/about/about-worker.webp" alt="{{ __('Technician with tablet') }}"/>
                <a href="/service" class="btn btn-primary btn-md">{{ __('Explore Our Capabilities') }} <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="3.2"></circle><path d="M12 2.5v2.6M12 18.9v2.6M4.6 4.6l1.8 1.8M17.6 17.6l1.8 1.8M2.5 12h2.6M18.9 12h2.6M4.6 19.4l1.8-1.8M17.6 6.4l1.8-1.8"></path></svg></a>
            </div>
        </div>
    </section>
    <section class="ces-profile">
        <div class="container">
            <div class="reveal ces-head" style="transition-delay:0ms">
                <span class="eyebrow">{{ __('Who We Are') }}</span>
                <h2 class="title-xl">{{ __('Cranium Energy Services SARL (CES)') }}</h2>
            </div>
            <div class="ces-grid">
                <article class="reveal ces-card" style="transition-delay:0ms">
                    <div>
                        <span class="eyebrow">{{ __('Our Strategy') }}</span>
                        <h3>{{ __('Integrated Engineering & Operational Efficiency') }}</h3>
                        <p>{{ __('Cranium Energy Services SARL (CES) is an integrated Ivorian company organized to provide specialized engineering and related services to clients operating in the upstream, midstream, and downstream sectors of the energy industry. Our strategy is based on accelerating field development and improving operational efficiency for our clients.') }}</p>
                    </div>
                    <div class="ces-sectors">
                        <span>{{ __('Upstream Sector') }}</span>
                        <span>{{ __('Midstream Sector') }}</span>
                        <span>{{ __('Downstream Sector') }}</span>
                    </div>
                </article>
                <article class="reveal ces-card dark" style="transition-delay:120ms">
                    <div>
                        <span class="eyebrow">{{ __('Our Vision') }}</span>
                        <h3>{{ __('Local Content Model in Côte d’Ivoire') }}</h3>
                        <p>{{ __('CES’s vision is to be the benchmark model for local content support in the petroleum industry in Côte d’Ivoire. Our unique solutions tackle the toughest operational challenges, optimize value, reduce costs, and maximize the sustainable economic recovery of oil and gas assets.') }}</p>
                    </div>
                    <div class="ces-pillars">
                        <div class="ces-pillar">
                            <strong>{{ __('Value') }}</strong>
                            <span>{{ __('Asset optimization') }}</span>
                        </div>
                        <div class="ces-pillar">
                            <strong>{{ __('Costs') }}</strong>
                            <span>{{ __('Controlled spending') }}</span>
                        </div>
                        <div class="ces-pillar">
                            <strong>{{ __('Sustainability') }}</strong>
                            <span>{{ __('Economic recovery') }}</span>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </section>
    <section class="services plain">
        <div class="container services-grid">
            <div class="reveal svc-cell" style="transition-delay:0ms">
                <div class="svc-card">
                    <h4>{{ __('Drilling Operations') }}</h4>
                    <hr/>
                    <p>{{ __('Advanced drilling solutions ensuring safe, efficient, and precise well execution across onshore and offshore projects.') }}</p>
                    <a href="/service" class="svc-arrow" aria-label="{{ __('Drilling Operations') }}"><svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true"><path d="M3 13L13 3M5 3h8v8"></path></svg></a>
                </div>
            </div>
            <div class="reveal svc-cell" style="transition-delay:80ms">
                <div class="svc-pic">
                    <img src="/assets/images/services/service-1.webp" alt="{{ __('Drilling Operations') }}"/>
                </div>
            </div>
            <div class="reveal svc-cell" style="transition-delay:160ms">
                <div class="svc-card">
                    <h4>{{ __('Field Development') }}</h4>
                    <hr/>
                    <p>{{ __('Strategic field development services enhancing reservoir performance and optimizing long-term production efficiency.') }}</p>
                    <a href="/service" class="svc-arrow" aria-label="{{ __('Field Development') }}"><svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true"><path d="M3 13L13 3M5 3h8v8"></path></svg></a>
                </div>
            </div>
            <div class="reveal svc-cell" style="transition-delay:240ms">
                <div class="svc-pic">
                    <img src="/assets/images/services/service-2.webp" alt="{{ __('Field Development') }}"/>
                </div>
            </div>
            <div class="reveal svc-cell" style="transition-delay:0ms">
                <div class="svc-pic">
                    <img src="/assets/images/services/service-3.webp" alt="{{ __('Pipeline Operations') }}"/>
                </div>
            </div>
            <div class="reveal svc-cell" style="transition-delay:80ms">
                <div class="svc-card">
                    <h4>{{ __('Pipeline Operations') }}</h4>
                    <hr/>
                    <p>{{ __('Reliable pipeline management ensuring safe transport, operational efficiency, and continuous energy distribution.') }}</p>
                    <a href="/service" class="svc-arrow" aria-label="{{ __('Pipeline Operations') }}"><svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true"><path d="M3 13L13 3M5 3h8v8"></path></svg></a>
                </div>
            </div>
            <div class="reveal svc-cell" style="transition-delay:160ms">
                <div class="svc-pic">
                    <img src="/assets/images/services/service-4.webp" alt="{{ __('Integrated Operations') }}"/>
                </div>
            </div>
            <div class="reveal svc-cell" style="transition-delay:240ms">
                <div class="svc-card">
                    <h4>{{ __('Integrated Operations') }}</h4>
                    <hr/>
                    <p>{{ __('Integrated engineering solutions improving coordination, productivity, and overall operational performance.') }}</p>
                    <a href="/service" class="svc-arrow" aria-label="{{ __('Integrated Operations') }}"><svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true"><path d="M3 13L13 3M5 3h8v8"></path></svg></a>
                </div>
            </div>
        </div>
    </section>
    <section class="outreach">
        <div class="container outreach-grid">
            <div class="reveal outreach-left" style="transition-delay:0ms">
                <span class="eyebrow">{{ __('Global Outreach') }}</span>
                <h2 class="title-xl">{{ __('Fueling Progress, One Barrel at a Time') }}</h2>
                <div class="map">
                    <img src="/assets/images/about/world-map.webp" alt="{{ __('World map') }}"/>
                    <div class="pin show" style="left:14%;top:56%">
                        <span class="pin-tip">{{ __('200,000 - barrels') }}</span>
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#0e2f3e" stroke-width="1.5" aria-hidden="true">
                            <path d="M12 22s7-6.2 7-12a7 7 0 10-14 0c0 5.8 7 12 7 12z"></path>
                            <circle cx="12" cy="10" r="2.6"></circle>
                        </svg>
                    </div>
                    <div class="pin show" style="left:25%;top:40%">
                        <span class="pin-tip">{{ __('400,000 - barrels') }}</span>
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#0e2f3e" stroke-width="1.5" aria-hidden="true">
                            <path d="M12 22s7-6.2 7-12a7 7 0 10-14 0c0 5.8 7 12 7 12z"></path>
                            <circle cx="12" cy="10" r="2.6"></circle>
                        </svg>
                    </div>
                    <div class="pin " style="left:20%;top:72%">
                        <span class="pin-tip">{{ __('100,000 - barrels') }}</span>
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#0e2f3e" stroke-width="1.5" aria-hidden="true">
                            <path d="M12 22s7-6.2 7-12a7 7 0 10-14 0c0 5.8 7 12 7 12z"></path>
                            <circle cx="12" cy="10" r="2.6"></circle>
                        </svg>
                    </div>
                    <div class="pin " style="left:29%;top:70%">
                        <span class="pin-tip">{{ __('300,000 - barrels') }}</span>
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#0e2f3e" stroke-width="1.5" aria-hidden="true">
                            <path d="M12 22s7-6.2 7-12a7 7 0 10-14 0c0 5.8 7 12 7 12z"></path>
                            <circle cx="12" cy="10" r="2.6"></circle>
                        </svg>
                    </div>
                </div>
            </div>
            <div class="reveal outreach-right" style="transition-delay:120ms">
                <div class="big-number">500,000 <em>+</em> <small>{{ __('Barrels') }}</small></div>
                <p>{{ __('Delivering consistent energy output through strategic operations, advanced technology, and reliable global production performance.') }}</p>
                <div class="stat-row">
                    <h3><span data-count="340" data-duration="2000" data-suffix="+">0+</span></h3>
                    <span class="line"></span>
                    <div>
                        <h5>{{ __('Completed Drilling Projects') }}</h5>
                        <p>{{ __('Successfully executed drilling projects with precision planning, safety compliance, and operational.') }}</p>
                    </div>
                </div>
                <div class="stat-row">
                    <h3><span data-count="500" data-duration="2000" data-suffix="+">0+</span></h3>
                    <span class="line"></span>
                    <div>
                        <h5>{{ __('Skilled Field Professionals') }}</h5>
                        <p>{{ __('Highly trained industry experts ensuring safe operations, technical accuracy, and dependable.') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="team-section">
        <div class="container">
            <div class="reveal team-head" style="transition-delay:0ms">
                <span class="eyebrow">{{ __('Our Team') }}</span>
                <h2 class="title-xl navy">{{ __('People Who Power Possibility') }}</h2>
            </div>
            <div class="team-grid" data-rotator="4000" style="grid-template-columns:repeat(3, 1fr)">
                <div class="team-slide">
                    <article class="team-card">
                        <a class="team-photo" href="/team/victor-ahmed"><img src="/assets/images/team/team-victor.webp" alt="Victor Ahmed"/></a>
                        <h4><a href="/team/victor-ahmed">Victor Ahmed</a></h4>
                        <p>{{ __('Executive Officer') }}</p>
                    </article>
                </div>
                <div class="team-slide">
                    <article class="team-card">
                        <a class="team-photo" href="/team/carlos-ramirez"><img src="/assets/images/team/team-carlos.webp" alt="Carlos Ramirez"/></a>
                        <h4><a href="/team/carlos-ramirez">Carlos Ramirez</a></h4>
                        <p>{{ __('Manager') }}</p>
                    </article>
                </div>
                <div class="team-slide">
                    <article class="team-card">
                        <a class="team-photo" href="/team/david-morgan"><img src="/assets/images/team/team-david.webp" alt="David Morgan"/></a>
                        <h4><a href="/team/david-morgan">David Morgan</a></h4>
                        <p>{{ __('Operator') }}</p>
                    </article>
                </div>
                <div class="team-slide" style="display:none">
                    <article class="team-card">
                        <a class="team-photo" href="/team/adam-lin"><img src="/assets/images/team/team-adam.webp" alt="Adam Lin"/></a>
                        <h4><a href="/team/adam-lin">Adam Lin</a></h4>
                        <p>{{ __('Executive Officer') }}</p>
                    </article>
                </div>
                <div class="team-slide" style="display:none">
                    <article class="team-card">
                        <a class="team-photo" href="/team/mei-tanaka"><img src="/assets/images/team/team-mei.webp" alt="Mei Tanaka"/></a>
                        <h4><a href="/team/mei-tanaka">Mei Tanaka</a></h4>
                        <p>{{ __('Consultant') }}</p>
                    </article>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection
