@extends('layouts.app')

@section('title', 'Oilrigpro – Oil & Gas Industry')

@section('content')
<main>
    <section class="hero" data-hero="true">
        <div class="hero-slide active" style="background-image:url(/images/hero-1.webp)">
            <div class="hero-overlay"></div>
            <div class="hero-content">
                <p class="hero-eyebrow">Powering Global Energy Infrastructure</p>
                <h1>Engineering the Energy Future</h1><a href="#" class="btn btn-primary btn-lg">Request Consultation</a>
            </div>
            <div class="hero-side">
                <ul>
                    <li>Safety</li>
                    <li class="accent">Reliability</li>
                    <li>Performance</li>
                </ul>
                <div class="hero-count">4,20,000<span>+</span></div>
            </div>
        </div>
        <div class="hero-slide " style="background-image:url(/images/hero-2.webp)">
            <div class="hero-overlay"></div>
            <div class="hero-content">
                <p class="hero-eyebrow">Driving the Energy Future</p>
                <h1>Advancing the Energy Future</h1><a href="#" class="btn btn-primary btn-lg">Request Consultation</a>
            </div>
            <div class="hero-side">
                <ul>
                    <li>Safety</li>
                    <li class="accent">Reliability</li>
                    <li>Performance</li>
                </ul>
                <div class="hero-count">5,20,000<span>+</span></div>
            </div>
        </div>
        <div class="hero-slide " style="background-image:url(/images/hero-3.webp)">
            <div class="hero-overlay"></div>
            <div class="hero-content">
                <p class="hero-eyebrow">Global Offshore Operations</p>
                <h1>Innovating the Energy Industry</h1><a href="#" class="btn btn-primary btn-lg">Request Consultation</a>
            </div>
            <div class="hero-side">
                <ul>
                    <li>Safety</li>
                    <li class="accent">Reliability</li>
                    <li>Performance</li>
                </ul>
                <div class="hero-count">3,00,000<span>+</span></div>
            </div>
        </div>
        <div class="hero-dots"><button class="on" aria-label="Slide 1"></button><button class="" aria-label="Slide 2"></button><button class="" aria-label="Slide 3"></button></div>
    </section>
    <section class="partners">
        <div class="partners-row">
            <div class="partner"><img src="/images/partner-square.png" alt="Square" /></div>
            <div class="partner"><img src="/images/partner-xfinity.png" alt="Xfinity" /></div>
            <div class="partner"><img src="/images/partner-fusion.png" alt="Fusion" /></div>
            <div class="partner"><img src="/images/partner-sysco.png" alt="Sysco" /></div>
            <div class="partner"><img src="/images/partner-kotona.png" alt="Kotona" /></div>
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
    <section class="lenders">
        <div class="lenders-clouds"></div>
        <div class="lenders-marquee" aria-hidden="true">
            <div class="marquee-track"><span>Drillr</span><span>Petros</span><span>Offrig</span><span>SeaRig</span><span>Drillr</span><span>Petros</span><span>Offrig</span><span>SeaRig</span><span>Drillr</span><span>Petros</span><span>Offrig</span><span>SeaRig</span><span>Drillr</span><span>Petros</span><span>Offrig</span><span>SeaRig</span><span>Drillr</span><span>Petros</span><span>Offrig</span><span>SeaRig</span><span>Drillr</span><span>Petros</span><span>Offrig</span><span>SeaRig</span></div>
        </div><img class="lenders-rig" src="/images/rig.webp" alt="Plateforme offshore" />
        <div class="container lenders-text">
            <div class="reveal " style="transition-delay:0ms"><span class="eyebrow">Trusted by Lenders</span>
                <h2 class="title-xl">Industry Lenders Worldwide</h2>
                <p>High-performance services across the oil and gas value.</p><a href="#" class="btn btn-primary btn-md">Explore Oilrig <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="3.2"></circle>
                        <path d="M12 2.5v2.6M12 18.9v2.6M4.6 4.6l1.8 1.8M17.6 17.6l1.8 1.8M2.5 12h2.6M18.9 12h2.6M4.6 19.4l1.8-1.8M17.6 6.4l1.8-1.8"></path>
                    </svg></a>
            </div>
        </div>
    </section>
    <section class="services ">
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
    <section class="faq">
        <div class="container faq-wrap"><span class="eyebrow">Faq</span>
            <h2 class="title-xl light">Your Oil Questions, Our Answers</h2>
            <div class="faq-list">
                <div class="faq-item open"><button class="faq-head" aria-expanded="true"><span class="faq-num">01.</span><span class="faq-q">Clearing Doubts About Oil Production</span><span class="faq-icon" aria-hidden="true"></span></button>
                    <div class="faq-body">
                        <p>We ensure transparent operations, advanced technology, and responsible production practices to maintain efficiency, environmental care, and long-term sustainability.</p>
                    </div>
                </div>
                <div class="faq-item "><button class="faq-head" aria-expanded="false"><span class="faq-num">02.</span><span class="faq-q">What services do you offer?</span><span class="faq-icon" aria-hidden="true"></span></button>
                    <div class="faq-body">
                        <p>We cover exploration, drilling, field development, pipeline operations and integrated engineering across onshore and offshore projects.</p>
                    </div>
                </div>
                <div class="faq-item "><button class="faq-head" aria-expanded="false"><span class="faq-num">03.</span><span class="faq-q">Do you handle offshore projects?</span><span class="faq-icon" aria-hidden="true"></span></button>
                    <div class="faq-body">
                        <p>Yes. Our teams operate offshore platforms worldwide with dedicated safety, logistics and engineering support.</p>
                    </div>
                </div>
                <div class="faq-item "><button class="faq-head" aria-expanded="false"><span class="faq-num">04.</span><span class="faq-q">What safety standards do you follow?</span><span class="faq-icon" aria-hidden="true"></span></button>
                    <div class="faq-body">
                        <p>We follow strict international HSE standards, with continuous training, audits and on-site safety supervision.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="blog">
        <div class="container">
            <div class="blog-head">
                <div><span class="eyebrow">Our Blog</span>
                    <h2 class="title-xl">The Next Wave of Oilfield Technology</h2>
                </div><a class="btn btn-primary btn-md" href="/blog">View All Blogs <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="3.2"></circle>
                        <path d="M12 2.5v2.6M12 18.9v2.6M4.6 4.6l1.8 1.8M17.6 17.6l1.8 1.8M2.5 12h2.6M18.9 12h2.6M4.6 19.4l1.8-1.8M17.6 6.4l1.8-1.8"></path>
                    </svg></a>
            </div>
            <div class="blog-grid" data-rotator="4500" style="grid-template-columns:repeat(3, 1fr)">
                <article class="post"><a class="post-img" href="/blog/pipeline-operations-in-oil-industry"><img src="/images/blog-1.webp" alt="Pipeline Operations in Oil Industry" /></a>
                    <div class="post-meta"><svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true">
                            <rect x="2" y="3" width="12" height="11" rx="1"></rect>
                            <path d="M2 6.5h12M5 1.5v3M11 1.5v3M5 9h2M9 9h2M5 11.5h2"></path>
                        </svg><span>November 12, 2025</span><i>/</i><span>Operations</span></div>
                    <h4>Pipeline Operations in Oil Industry</h4><a class="read-more" href="/blog/pipeline-operations-in-oil-industry">Read More <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <path d="M2 8h12M9 3l5 5-5 5"></path>
                        </svg></a>
                </article>
                <article class="post"><a class="post-img" href="/blog/industrial-automation-in-oil-operations"><img src="/images/blog-2.webp" alt="Industrial Automation in Oil Operations" /></a>
                    <div class="post-meta"><svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true">
                            <rect x="2" y="3" width="12" height="11" rx="1"></rect>
                            <path d="M2 6.5h12M5 1.5v3M11 1.5v3M5 9h2M9 9h2M5 11.5h2"></path>
                        </svg><span>November 12, 2025</span><i>/</i><span>Energy</span></div>
                    <h4>Industrial Automation in Oil Operations</h4><a class="read-more" href="/blog/industrial-automation-in-oil-operations">Read More <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <path d="M2 8h12M9 3l5 5-5 5"></path>
                        </svg></a>
                </article>
                <article class="post"><a class="post-img" href="/blog/oil-and-gas-safety-operations"><img src="/images/blog-3.webp" alt="Oil and Gas Safety Operations" /></a>
                    <div class="post-meta"><svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true">
                            <rect x="2" y="3" width="12" height="11" rx="1"></rect>
                            <path d="M2 6.5h12M5 1.5v3M11 1.5v3M5 9h2M9 9h2M5 11.5h2"></path>
                        </svg><span>November 12, 2025</span><i>/</i><span>Technology</span></div>
                    <h4>Oil and Gas Safety Operations</h4><a class="read-more" href="/blog/oil-and-gas-safety-operations">Read More <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <path d="M2 8h12M9 3l5 5-5 5"></path>
                        </svg></a>
                </article>
                <article class="post" style="display:none"><a class="post-img" href="/blog/oil-and-gas-operations-overview"><img src="/images/blog-4.webp" alt="Oil and Gas Operations Overview" /></a>
                    <div class="post-meta"><svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true">
                            <rect x="2" y="3" width="12" height="11" rx="1"></rect>
                            <path d="M2 6.5h12M5 1.5v3M11 1.5v3M5 9h2M9 9h2M5 11.5h2"></path>
                        </svg><span>November 12, 2025</span><i>/</i><span>Refining</span></div>
                    <h4>Oil and Gas Operations Overview</h4><a class="read-more" href="/blog/oil-and-gas-operations-overview">Read More <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <path d="M2 8h12M9 3l5 5-5 5"></path>
                        </svg></a>
                </article>
                <article class="post" style="display:none"><a class="post-img" href="/blog/oil-exploration-and-drilling-operations-2"><img src="/images/blog-5.webp" alt="Oil Exploration and Drilling Operations" /></a>
                    <div class="post-meta"><svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true">
                            <rect x="2" y="3" width="12" height="11" rx="1"></rect>
                            <path d="M2 6.5h12M5 1.5v3M11 1.5v3M5 9h2M9 9h2M5 11.5h2"></path>
                        </svg><span>November 12, 2025</span><i>/</i><span>Production</span></div>
                    <h4>Oil Exploration and Drilling Operations</h4><a class="read-more" href="/blog/oil-exploration-and-drilling-operations-2">Read More <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <path d="M2 8h12M9 3l5 5-5 5"></path>
                        </svg></a>
                </article>
                <article class="post" style="display:none"><a class="post-img" href="/blog/upstream-oil-and-gas-operations"><img src="/images/blog-6.webp" alt="Upstream Oil and Gas Operations" /></a>
                    <div class="post-meta"><svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true">
                            <rect x="2" y="3" width="12" height="11" rx="1"></rect>
                            <path d="M2 6.5h12M5 1.5v3M11 1.5v3M5 9h2M9 9h2M5 11.5h2"></path>
                        </svg><span>November 12, 2025</span><i>/</i><span>Onshore</span></div>
                    <h4>Upstream Oil and Gas Operations</h4><a class="read-more" href="/blog/upstream-oil-and-gas-operations">Read More <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <path d="M2 8h12M9 3l5 5-5 5"></path>
                        </svg></a>
                </article>
            </div>
        </div>
    </section>
</main>
@endsection
