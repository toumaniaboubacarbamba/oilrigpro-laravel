@extends('layouts.app')

@section('title', 'About us – Oilrigpro')

@section('content')
<main>
    <section class="page-banner ">
        <div class="page-banner-inner">
            <h1>About us</h1>
        </div>
        <div class="page-banner-line"></div>
        <div class="page-banner-inner">
            <nav class="crumbs" aria-label="Breadcrumb"><a href="/">Home</a><span class="crumb"><svg width="10" height="10" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true">
                        <path d="M4 2l4 4-4 4"></path>
                    </svg><em>About us</em></span></nav>
        </div>
    </section>
    <section class="about">
        <div class="container about-grid">
            <div class="reveal about-left" style="transition-delay:0ms"><span class="eyebrow">About Us</span>
                <h2 class="title-xl">Projects Completed &amp; Field Professionals</h2><img class="about-tank" src="/images/about-tank.webp" alt="Réservoir de stockage" />
            </div>
            <div class="reveal about-mid" style="transition-delay:120ms">
                <p class="about-intro">OilRigPro is a globally recognized oil and gas services provider specializing in exploration, drilling, pipeline construction, and operational management.</p>
                <h4 class="about-sub">Dedicated to Excellence in Oil and Gas Service</h4>
                <ul class="about-list">
                    <li>Safety is at the core of everything we do</li>
                    <li>Our team of skilled engineers and technical</li>
                    <li>We adhere to rigorous quality control</li>
                </ul>
                <div class="about-stats">
                    <div class="badge"><img src="/images/badge.webp" alt="" /><span>2500+ Employes</span></div>
                    <div class="stat">
                        <h3><span data-count="57" data-duration="2000" data-suffix="+">0+</span></h3>
                        <h5>Active Fields</h5>
                    </div>
                </div>
            </div>
            <div class="reveal about-right" style="transition-delay:240ms"><img class="about-worker" src="/images/about-worker.webp" alt="Technicien avec tablette" /><a href="#" class="btn btn-primary btn-md">Explore Our Capabilities <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="3.2"></circle>
                        <path d="M12 2.5v2.6M12 18.9v2.6M4.6 4.6l1.8 1.8M17.6 17.6l1.8 1.8M2.5 12h2.6M18.9 12h2.6M4.6 19.4l1.8-1.8M17.6 6.4l1.8-1.8"></path>
                    </svg></a></div>
        </div>
    </section>
    <section class="services plain">
        <div class="container services-grid">
            <div class="reveal svc-cell" style="transition-delay:0ms">
                <div class="svc-card">
                    <h4>Drilling Operations</h4>
                    <hr />
                    <p>Advanced drilling solutions ensuring safe, efficient, and precise well execution across onshore and offshore projects.</p><a href="#" class="svc-arrow" aria-label="Drilling Operations"><svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true">
                            <path d="M3 13L13 3M5 3h8v8"></path>
                        </svg></a>
                </div>
            </div>
            <div class="reveal svc-cell" style="transition-delay:80ms">
                <div class="svc-pic"><img src="/images/service-1.webp" alt="Drilling Operations" /></div>
            </div>
            <div class="reveal svc-cell" style="transition-delay:160ms">
                <div class="svc-card">
                    <h4>Field Development</h4>
                    <hr />
                    <p>Strategic field development services enhancing reservoir performance and optimizing long-term production efficiency.</p><a href="#" class="svc-arrow" aria-label="Field Development"><svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true">
                            <path d="M3 13L13 3M5 3h8v8"></path>
                        </svg></a>
                </div>
            </div>
            <div class="reveal svc-cell" style="transition-delay:240ms">
                <div class="svc-pic"><img src="/images/service-2.webp" alt="Field Development" /></div>
            </div>
            <div class="reveal svc-cell" style="transition-delay:0ms">
                <div class="svc-pic"><img src="/images/service-3.webp" alt="Pipeline Operations" /></div>
            </div>
            <div class="reveal svc-cell" style="transition-delay:80ms">
                <div class="svc-card">
                    <h4>Pipeline Operations</h4>
                    <hr />
                    <p>Reliable pipeline management ensuring safe transport, operational efficiency, and continuous energy distribution.</p><a href="#" class="svc-arrow" aria-label="Pipeline Operations"><svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true">
                            <path d="M3 13L13 3M5 3h8v8"></path>
                        </svg></a>
                </div>
            </div>
            <div class="reveal svc-cell" style="transition-delay:160ms">
                <div class="svc-pic"><img src="/images/service-4.webp" alt="Integrated Operations" /></div>
            </div>
            <div class="reveal svc-cell" style="transition-delay:240ms">
                <div class="svc-card">
                    <h4>Integrated Operations</h4>
                    <hr />
                    <p>Integrated engineering solutions improving coordination, productivity, and overall operational performance.</p><a href="#" class="svc-arrow" aria-label="Integrated Operations"><svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true">
                            <path d="M3 13L13 3M5 3h8v8"></path>
                        </svg></a>
                </div>
            </div>
        </div>
    </section>
    <section class="outreach">
        <div class="container outreach-grid">
            <div class="reveal outreach-left" style="transition-delay:0ms"><span class="eyebrow">Global Outreach</span>
                <h2 class="title-xl">Fueling Progress, One Barrel at a Time</h2>
                <div class="map"><img src="/images/world-map.webp" alt="Carte du monde" />
                    <div class="pin show" style="left:14%;top:56%"><span class="pin-tip">200,000 - barrels</span><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#0e2f3e" stroke-width="1.5" aria-hidden="true">
                            <path d="M12 22s7-6.2 7-12a7 7 0 10-14 0c0 5.8 7 12 7 12z"></path>
                            <circle cx="12" cy="10" r="2.6"></circle>
                        </svg></div>
                    <div class="pin show" style="left:25%;top:40%"><span class="pin-tip">400,000 - barrels</span><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#0e2f3e" stroke-width="1.5" aria-hidden="true">
                            <path d="M12 22s7-6.2 7-12a7 7 0 10-14 0c0 5.8 7 12 7 12z"></path>
                            <circle cx="12" cy="10" r="2.6"></circle>
                        </svg></div>
                    <div class="pin " style="left:20%;top:72%"><span class="pin-tip">100,000 - barrels</span><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#0e2f3e" stroke-width="1.5" aria-hidden="true">
                            <path d="M12 22s7-6.2 7-12a7 7 0 10-14 0c0 5.8 7 12 7 12z"></path>
                            <circle cx="12" cy="10" r="2.6"></circle>
                        </svg></div>
                    <div class="pin " style="left:29%;top:70%"><span class="pin-tip">300,000 - barrels</span><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#0e2f3e" stroke-width="1.5" aria-hidden="true">
                            <path d="M12 22s7-6.2 7-12a7 7 0 10-14 0c0 5.8 7 12 7 12z"></path>
                            <circle cx="12" cy="10" r="2.6"></circle>
                        </svg></div>
                </div>
            </div>
            <div class="reveal outreach-right" style="transition-delay:120ms">
                <div class="big-number">500,000 <em>+</em> <small>Barrels</small></div>
                <p>Delivering consistent energy output through strategic operations, advanced technology, and reliable global production performance.</p>
                <div class="stat-row">
                    <h3><span data-count="340" data-duration="2000" data-suffix="+">0+</span></h3><span class="line"></span>
                    <div>
                        <h5>Completed Drilling Projects</h5>
                        <p>Successfully executed drilling projects with precision planning, safety compliance, and operational.</p>
                    </div>
                </div>
                <div class="stat-row">
                    <h3><span data-count="500" data-duration="2000" data-suffix="+">0+</span></h3><span class="line"></span>
                    <div>
                        <h5>Skilled Field Professionals</h5>
                        <p>Highly trained industry experts ensuring safe operations, technical accuracy, and dependable.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="team-section">
        <div class="container">
            <div class="reveal team-head" style="transition-delay:0ms"><span class="eyebrow">Our Team</span>
                <h2 class="title-xl navy">People Who Power Possibility</h2>
            </div>
            <div class="team-grid" data-rotator="4000" style="grid-template-columns:repeat(3, 1fr)">
                <div class="team-slide">
                    <article class="team-card"><a class="team-photo" href="/team/victor-ahmed"><img src="/images/team-victor.webp" alt="Victor Ahmed" /></a>
                        <h4><a href="/team/victor-ahmed">Victor Ahmed</a></h4>
                        <p>Executive Officer</p>
                    </article>
                </div>
                <div class="team-slide">
                    <article class="team-card"><a class="team-photo" href="/team/carlos-ramirez"><img src="/images/team-carlos.webp" alt="Carlos Ramirez" /></a>
                        <h4><a href="/team/carlos-ramirez">Carlos Ramirez</a></h4>
                        <p>Manager</p>
                    </article>
                </div>
                <div class="team-slide">
                    <article class="team-card"><a class="team-photo" href="/team/david-morgan"><img src="/images/team-david.webp" alt="David Morgan" /></a>
                        <h4><a href="/team/david-morgan">David Morgan</a></h4>
                        <p>Operator</p>
                    </article>
                </div>
                <div class="team-slide" style="display:none">
                    <article class="team-card"><a class="team-photo" href="/team/adam-lin"><img src="/images/team-adam.webp" alt="Adam Lin" /></a>
                        <h4><a href="/team/adam-lin">Adam Lin</a></h4>
                        <p>Executive Officer</p>
                    </article>
                </div>
                <div class="team-slide" style="display:none">
                    <article class="team-card"><a class="team-photo" href="/team/mei-tanaka"><img src="/images/team-mei.webp" alt="Mei Tanaka" /></a>
                        <h4><a href="/team/mei-tanaka">Mei Tanaka</a></h4>
                        <p>Consultant</p>
                    </article>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection
