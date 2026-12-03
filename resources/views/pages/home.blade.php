@extends('layouts.app')

@section('title', __('Cranium Energy Services – Oil & Gas Industry'))

@section('content')
<main>
    <section class="hero" data-hero="true">
        <div class="hero-slide active" style="background-image:url(/assets/images/home/hero-1.webp)">
            <div class="hero-overlay"></div>
            <div class="hero-content">
                <p class="hero-eyebrow">{{ __('Powering Global Energy Infrastructure') }}</p>
                <h1>{{ __('Engineering the Energy Future') }}</h1>
                <a href="/contact" class="btn btn-primary btn-lg">{{ __('Request Consultation') }}</a>
            </div>
            <div class="hero-side">
                <ul>
                    <li>{{ __('Safety') }}</li>
                    <li class="accent">{{ __('Reliability') }}</li>
                    <li>{{ __('Performance') }}</li>
                </ul>
                <div class="hero-count">4,20,000<span>+</span></div>
            </div>
        </div>
        <div class="hero-slide " style="background-image:url(/assets/images/home/hero-2.webp)">
            <div class="hero-overlay"></div>
            <div class="hero-content">
                <p class="hero-eyebrow">{{ __('Driving the Energy Future') }}</p>
                <h1>{{ __('Advancing the Energy Future') }}</h1>
                <a href="/contact" class="btn btn-primary btn-lg">{{ __('Request Consultation') }}</a>
            </div>
            <div class="hero-side">
                <ul>
                    <li>{{ __('Safety') }}</li>
                    <li class="accent">{{ __('Reliability') }}</li>
                    <li>{{ __('Performance') }}</li>
                </ul>
                <div class="hero-count">5,20,000<span>+</span></div>
            </div>
        </div>
        <div class="hero-slide " style="background-image:url(/assets/images/home/hero-3.webp)">
            <div class="hero-overlay"></div>
            <div class="hero-content">
                <p class="hero-eyebrow">{{ __('Global Offshore Operations') }}</p>
                <h1>{{ __('Innovating the Energy Industry') }}</h1>
                <a href="/contact" class="btn btn-primary btn-lg">{{ __('Request Consultation') }}</a>
            </div>
            <div class="hero-side">
                <ul>
                    <li>{{ __('Safety') }}</li>
                    <li class="accent">{{ __('Reliability') }}</li>
                    <li>{{ __('Performance') }}</li>
                </ul>
                <div class="hero-count">3,00,000<span>+</span></div>
            </div>
        </div>
        <div class="hero-dots">
            <button class="on" aria-label="Slide 1"></button>
            <button class="" aria-label="Slide 2"></button>
            <button class="" aria-label="Slide 3"></button>
        </div>
    </section>
    <section class="partners">
        <div class="partners-row">
            <div class="partner">
                <img src="/assets/images/home/partner-square.png" alt="Square"/>
            </div>
            <div class="partner">
                <img src="/assets/images/home/partner-xfinity.png" alt="Xfinity"/>
            </div>
            <div class="partner">
                <img src="/assets/images/home/partner-fusion.png" alt="Fusion"/>
            </div>
            <div class="partner">
                <img src="/assets/images/home/partner-sysco.png" alt="Sysco"/>
            </div>
            <div class="partner">
                <img src="/assets/images/home/partner-kotona.png" alt="Kotona"/>
            </div>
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
                        <span>{{ __('2500+ Employes') }}</span>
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
    <section class="lenders">
        <div class="lenders-clouds"></div>
        <div class="lenders-marquee" aria-hidden="true">
            <div class="marquee-track">
                <span>{{ __('THE IVORIAN FLAGSHIP OF THE ENERGY INDUSTRY') }}</span>
                <span>{{ __('THE IVORIAN FLAGSHIP OF THE ENERGY INDUSTRY') }}</span>
                <span>{{ __('THE IVORIAN FLAGSHIP OF THE ENERGY INDUSTRY') }}</span>
                <span>{{ __('THE IVORIAN FLAGSHIP OF THE ENERGY INDUSTRY') }}</span>
                <span>{{ __('THE IVORIAN FLAGSHIP OF THE ENERGY INDUSTRY') }}</span>
                <span>{{ __('THE IVORIAN FLAGSHIP OF THE ENERGY INDUSTRY') }}</span>
            </div>
        </div>
        <img class="lenders-rig" src="/assets/images/home/rig.webp" alt="{{ __('Offshore platform') }}"/>
        <div class="container lenders-text">
            <div class="reveal " style="transition-delay:0ms">
                <span class="eyebrow">{{ __('Trusted by Lenders') }}</span>
                <h2 class="title-xl">{{ __('Industry Lenders Worldwide') }}</h2>
                <p>{{ __('High-performance services across the oil and gas value.') }}</p>
                <a href="/about" class="btn btn-primary btn-md">{{ __('Explore Oilrig') }} <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="3.2"></circle><path d="M12 2.5v2.6M12 18.9v2.6M4.6 4.6l1.8 1.8M17.6 17.6l1.8 1.8M2.5 12h2.6M18.9 12h2.6M4.6 19.4l1.8-1.8M17.6 6.4l1.8-1.8"></path></svg></a>
            </div>
        </div>
    </section>
    <section class="services ">
        <div class="container services-grid">
            <div class="reveal svc-cell" style="transition-delay:0ms">
                <div class="svc-card">
                    <h4>{{ __('End-to-End Oil and Gas Solutions') }}</h4>
                    <hr/>
                    <p>{{ __('We guide projects from opportunity maturation through technical studies, engineering, and delivery.') }}</p>
                    <a href="{{ route('service.show', 'end-to-end-oil-and-gas-solutions', false) }}" class="svc-arrow" aria-label="{{ __('End-to-End Oil and Gas Solutions') }}"><svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true"><path d="M3 13L13 3M5 3h8v8"></path></svg></a>
                </div>
            </div>
            <div class="reveal svc-cell" style="transition-delay:80ms">
                <a href="{{ route('service.show', 'end-to-end-oil-and-gas-solutions', false) }}" class="svc-pic" aria-label="{{ __('Drilling Operations') }}">
                    <img src="/assets/images/services/service-1.webp" alt="{{ __('End-to-End Oil and Gas Solutions') }}"/>
                </a>
            </div>
            <div class="reveal svc-cell" style="transition-delay:160ms">
                <div class="svc-card">
                    <h4>{{ __('Energy Project Planning and Execution') }}</h4>
                    <hr/>
                    <p>{{ __('Our teams provide studies, technical design, and specialized support throughout energy projects.') }}</p>
                    <a href="{{ route('service.show', 'energy-project-planning-and-execution', false) }}" class="svc-arrow" aria-label="{{ __('Energy Project Planning and Execution') }}"><svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true"><path d="M3 13L13 3M5 3h8v8"></path></svg></a>
                </div>
            </div>
            <div class="reveal svc-cell" style="transition-delay:240ms">
                <a href="{{ route('service.show', 'energy-project-planning-and-execution', false) }}" class="svc-pic" aria-label="{{ __('Field Development') }}">
                    <img src="/assets/images/services/service-2.webp" alt="{{ __('Energy Project Planning and Execution') }}"/>
                </a>
            </div>
            <div class="reveal svc-cell" style="transition-delay:0ms">
                <a href="{{ route('service.show', 'oil-and-gas-supply-chain-solutions', false) }}" class="svc-pic" aria-label="{{ __('Pipeline Operations') }}">
                    <img src="/assets/images/services/service-3.webp" alt="{{ __('Oil and Gas Supply Chain Solutions') }}"/>
                </a>
            </div>
            <div class="reveal svc-cell" style="transition-delay:80ms">
                <div class="svc-card">
                    <h4>{{ __('Oil and Gas Supply Chain Solutions') }}</h4>
                    <hr/>
                    <p>{{ __('We inspect equipment and assess its integrity to identify defects and plan targeted interventions.') }}</p>
                    <a href="{{ route('service.show', 'oil-and-gas-supply-chain-solutions', false) }}" class="svc-arrow" aria-label="{{ __('Oil and Gas Supply Chain Solutions') }}"><svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true"><path d="M3 13L13 3M5 3h8v8"></path></svg></a>
                </div>
            </div>
            <div class="reveal svc-cell" style="transition-delay:160ms">
                <a href="{{ route('service.show', 'offshore-oil-and-gas-support-services', false) }}" class="svc-pic" aria-label="{{ __('Integrated Operations') }}">
                    <img src="/assets/images/services/service-4.webp" alt="{{ __('Offshore Oil and Gas Support Services') }}"/>
                </a>
            </div>
            <div class="reveal svc-cell" style="transition-delay:240ms">
                <div class="svc-card">
                    <h4>{{ __('Offshore Oil and Gas Support Services') }}</h4>
                    <hr/>
                    <p>{{ __('We inspect facilities and infrastructure to detect anomalies and prioritize maintenance work.') }}</p>
                    <a href="{{ route('service.show', 'offshore-oil-and-gas-support-services', false) }}" class="svc-arrow" aria-label="{{ __('Offshore Oil and Gas Support Services') }}"><svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true"><path d="M3 13L13 3M5 3h8v8"></path></svg></a>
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
    <section class="faq">
        <div class="container faq-wrap">
            <span class="eyebrow">{{ __('Faq') }}</span>
            <h2 class="title-xl light">{{ __('Your Oil Questions, Our Answers') }}</h2>
            <div class="faq-list">
                <div class="faq-item open">
                    <button class="faq-head" aria-expanded="true"><span class="faq-num">01.</span><span class="faq-q">{{ __('Clearing Doubts About Oil Production') }}</span><span class="faq-icon" aria-hidden="true"></span></button>
                    <div class="faq-body">
                        <p>{{ __('We ensure transparent operations, advanced technology, and responsible production practices to maintain efficiency, environmental care, and long-term sustainability.') }}</p>
                    </div>
                </div>
                <div class="faq-item ">
                    <button class="faq-head" aria-expanded="false"><span class="faq-num">02.</span><span class="faq-q">{{ __('What services do you offer?') }}</span><span class="faq-icon" aria-hidden="true"></span></button>
                    <div class="faq-body">
                        <p>{{ __('We cover exploration, drilling, field development, pipeline operations and integrated engineering across onshore and offshore projects.') }}</p>
                    </div>
                </div>
                <div class="faq-item ">
                    <button class="faq-head" aria-expanded="false"><span class="faq-num">03.</span><span class="faq-q">{{ __('Do you handle offshore projects?') }}</span><span class="faq-icon" aria-hidden="true"></span></button>
                    <div class="faq-body">
                        <p>{{ __('Yes. Our teams operate offshore platforms worldwide with dedicated safety, logistics and engineering support.') }}</p>
                    </div>
                </div>
                <div class="faq-item ">
                    <button class="faq-head" aria-expanded="false"><span class="faq-num">04.</span><span class="faq-q">{{ __('What safety standards do you follow?') }}</span><span class="faq-icon" aria-hidden="true"></span></button>
                    <div class="faq-body">
                        <p>{{ __('We follow strict international HSE standards, with continuous training, audits and on-site safety supervision.') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="blog">
        <div class="container">
            <div class="blog-head">
                <div>
                    <span class="eyebrow">{{ __('Our Projects') }}</span>
                    <h2 class="title-xl">{{ __('The Next Wave of Oilfield Technology') }}</h2>
                </div>
                <a class="btn btn-primary btn-md" href="/projects">{{ __('View All Projects') }} <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="3.2"></circle><path d="M12 2.5v2.6M12 18.9v2.6M4.6 4.6l1.8 1.8M17.6 17.6l1.8 1.8M2.5 12h2.6M18.9 12h2.6M4.6 19.4l1.8-1.8M17.6 6.4l1.8-1.8"></path></svg></a>
            </div>
            <div class="blog-grid" data-rotator="4500" style="grid-template-columns:repeat(3, 1fr)">
                <article class="post">
                    <a class="post-img" href="/blog/pipeline-operations-in-oil-industry"><img src="/assets/images/blog/blog-1.webp" alt="{{ __('Pipeline Operations in Oil Industry') }}"/></a>
                    <div class="post-meta">
                        <svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true">
                            <rect x="2" y="3" width="12" height="11" rx="1"></rect>
                            <path d="M2 6.5h12M5 1.5v3M11 1.5v3M5 9h2M9 9h2M5 11.5h2"></path>
                        </svg>
                        <span>November 12, 2025</span>
                        <i>/</i>
                        <span>{{ __('Operations') }}</span>
                    </div>
                    <h4>{{ __('Pipeline Operations in Oil Industry') }}</h4>
                    <a class="read-more" href="/blog/pipeline-operations-in-oil-industry">{{ __('Read More') }} <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M2 8h12M9 3l5 5-5 5"></path></svg></a>
                </article>
                <article class="post">
                    <a class="post-img" href="/blog/industrial-automation-in-oil-operations"><img src="/assets/images/blog/blog-2.webp" alt="{{ __('Industrial Automation in Oil Operations') }}"/></a>
                    <div class="post-meta">
                        <svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true">
                            <rect x="2" y="3" width="12" height="11" rx="1"></rect>
                            <path d="M2 6.5h12M5 1.5v3M11 1.5v3M5 9h2M9 9h2M5 11.5h2"></path>
                        </svg>
                        <span>November 12, 2025</span>
                        <i>/</i>
                        <span>{{ __('Energy') }}</span>
                    </div>
                    <h4>{{ __('Industrial Automation in Oil Operations') }}</h4>
                    <a class="read-more" href="/blog/industrial-automation-in-oil-operations">{{ __('Read More') }} <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M2 8h12M9 3l5 5-5 5"></path></svg></a>
                </article>
                <article class="post">
                    <a class="post-img" href="/blog/oil-and-gas-safety-operations"><img src="/assets/images/blog/blog-3.webp" alt="{{ __('Oil and Gas Safety Operations') }}"/></a>
                    <div class="post-meta">
                        <svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true">
                            <rect x="2" y="3" width="12" height="11" rx="1"></rect>
                            <path d="M2 6.5h12M5 1.5v3M11 1.5v3M5 9h2M9 9h2M5 11.5h2"></path>
                        </svg>
                        <span>November 12, 2025</span>
                        <i>/</i>
                        <span>{{ __('Technology') }}</span>
                    </div>
                    <h4>{{ __('Oil and Gas Safety Operations') }}</h4>
                    <a class="read-more" href="/blog/oil-and-gas-safety-operations">{{ __('Read More') }} <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M2 8h12M9 3l5 5-5 5"></path></svg></a>
                </article>
                <article class="post" style="display:none">
                    <a class="post-img" href="/blog/oil-and-gas-operations-overview"><img src="/assets/images/blog/blog-4.webp" alt="{{ __('Oil and Gas Operations Overview') }}"/></a>
                    <div class="post-meta">
                        <svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true">
                            <rect x="2" y="3" width="12" height="11" rx="1"></rect>
                            <path d="M2 6.5h12M5 1.5v3M11 1.5v3M5 9h2M9 9h2M5 11.5h2"></path>
                        </svg>
                        <span>November 12, 2025</span>
                        <i>/</i>
                        <span>{{ __('Refining') }}</span>
                    </div>
                    <h4>{{ __('Oil and Gas Operations Overview') }}</h4>
                    <a class="read-more" href="/blog/oil-and-gas-operations-overview">{{ __('Read More') }} <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M2 8h12M9 3l5 5-5 5"></path></svg></a>
                </article>
                <article class="post" style="display:none">
                    <a class="post-img" href="/blog/oil-exploration-and-drilling-operations-2"><img src="/assets/images/blog/blog-5.webp" alt="{{ __('Oil Exploration and Drilling Operations') }}"/></a>
                    <div class="post-meta">
                        <svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true">
                            <rect x="2" y="3" width="12" height="11" rx="1"></rect>
                            <path d="M2 6.5h12M5 1.5v3M11 1.5v3M5 9h2M9 9h2M5 11.5h2"></path>
                        </svg>
                        <span>November 12, 2025</span>
                        <i>/</i>
                        <span>{{ __('Production') }}</span>
                    </div>
                    <h4>{{ __('Oil Exploration and Drilling Operations') }}</h4>
                    <a class="read-more" href="/blog/oil-exploration-and-drilling-operations-2">{{ __('Read More') }} <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M2 8h12M9 3l5 5-5 5"></path></svg></a>
                </article>
                <article class="post" style="display:none">
                    <a class="post-img" href="/blog/upstream-oil-and-gas-operations"><img src="/assets/images/blog/blog-6.webp" alt="{{ __('Upstream Oil and Gas Operations') }}"/></a>
                    <div class="post-meta">
                        <svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true">
                            <rect x="2" y="3" width="12" height="11" rx="1"></rect>
                            <path d="M2 6.5h12M5 1.5v3M11 1.5v3M5 9h2M9 9h2M5 11.5h2"></path>
                        </svg>
                        <span>November 12, 2025</span>
                        <i>/</i>
                        <span>{{ __('Onshore') }}</span>
                    </div>
                    <h4>{{ __('Upstream Oil and Gas Operations') }}</h4>
                    <a class="read-more" href="/blog/upstream-oil-and-gas-operations">{{ __('Read More') }} <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M2 8h12M9 3l5 5-5 5"></path></svg></a>
                </article>
            </div>
        </div>
    </section>
</main>
@endsection
