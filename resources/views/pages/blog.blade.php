@extends('layouts.app')

@section('title', __('Projects') . ' – Cranium Energy Services')

@section('content')
<main>
    <section class="page-banner ">
        <div class="page-banner-inner">
            <h1>{{ __('Projects') }}</h1>
        </div>
        <div class="page-banner-line"></div>
        <div class="page-banner-inner">
            <nav class="crumbs" aria-label="Breadcrumb">
                <a href="/">{{ __('Home') }}</a>
                <span class="crumb"><svg width="10" height="10" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true"><path d="M4 2l4 4-4 4"></path></svg><em>{{ __('Projects') }}</em></span>
            </nav>
        </div>
    </section>
    <section class="blog-wrap">
        <div class="container blog-layout">
            <div class="blog-main" data-paginated="true">
                <article class="bp-card" data-page="1">
                    <a class="bp-img" href="/blog/oil-and-gas-operations-overview"><img src="/assets/images/blog/blog-big-overview.webp" alt="Oil and Gas Operations Overview"/></a>
                    <div class="bp-meta">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true">
                            <rect x="2" y="3" width="12" height="11" rx="1"></rect>
                            <path d="M2 6.5h12M5 1.5v3M11 1.5v3M5 9h2M9 9h2M5 11.5h2"></path>
                        </svg>
                        <span>November 12, 2025</span>
                        <i>/</i>
                        <span>{{ __('Refining') }}</span>
                    </div>
                    <h3 class="cap"><a href="/blog/oil-and-gas-operations-overview">{{ __('Oil and Gas Operations Overview') }}</a></h3>
                    <p>{{ __('There are many industries and organizations that depend on efficient systems to achieve sustainable growth and long-term success. From energy production and infrastructure development to industrial..') }}</p>
                    <a class="bp-more" href="/blog/oil-and-gas-operations-overview">{{ __('Read More') }} <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M2 8h12M9 3l5 5-5 5"></path></svg></a>
                </article>
                <article class="bp-card" data-page="1">
                    <a class="bp-img" href="/blog/oil-exploration-and-drilling-operations-2"><img src="/assets/images/blog/blog-big-exploration.webp" alt="Oil Exploration and Drilling Operations"/></a>
                    <div class="bp-meta">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true">
                            <rect x="2" y="3" width="12" height="11" rx="1"></rect>
                            <path d="M2 6.5h12M5 1.5v3M11 1.5v3M5 9h2M9 9h2M5 11.5h2"></path>
                        </svg>
                        <span>November 12, 2025</span>
                        <i>/</i>
                        <span>{{ __('Production') }}</span>
                    </div>
                    <h3 class="cap"><a href="/blog/oil-exploration-and-drilling-operations-2">{{ __('Oil Exploration and Drilling Operations') }}</a></h3>
                    <p>{{ __('There are many industries and organizations that depend on efficient systems to achieve sustainable growth and long-term success. From energy production and infrastructure development to industrial..') }}</p>
                    <a class="bp-more" href="/blog/oil-exploration-and-drilling-operations-2">{{ __('Read More') }} <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M2 8h12M9 3l5 5-5 5"></path></svg></a>
                </article>
                <article class="bp-card" data-page="1">
                    <a class="bp-img" href="/blog/upstream-oil-and-gas-operations"><img src="/assets/images/blog/blog-big-upstream.webp" alt="Upstream Oil and Gas Operations"/></a>
                    <div class="bp-meta">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true">
                            <rect x="2" y="3" width="12" height="11" rx="1"></rect>
                            <path d="M2 6.5h12M5 1.5v3M11 1.5v3M5 9h2M9 9h2M5 11.5h2"></path>
                        </svg>
                        <span>November 12, 2025</span>
                        <i>/</i>
                        <span>{{ __('Onshore') }}</span>
                    </div>
                    <h3 class="cap"><a href="/blog/upstream-oil-and-gas-operations">{{ __('Upstream Oil and Gas Operations') }}</a></h3>
                    <p>{{ __('There are many industries and organizations that depend on efficient systems to achieve sustainable growth and long-term success. From energy production and infrastructure development to industrial..') }}</p>
                    <a class="bp-more" href="/blog/upstream-oil-and-gas-operations">{{ __('Read More') }} <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M2 8h12M9 3l5 5-5 5"></path></svg></a>
                </article>
                <article class="bp-card" data-page="2" style="display:none">
                    <a class="bp-img" href="/blog/pipeline-operations-in-oil-industry"><img src="/assets/images/blog/blog-1.webp" alt="Pipeline Operations in Oil Industry"/></a>
                    <div class="bp-meta">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true">
                            <rect x="2" y="3" width="12" height="11" rx="1"></rect>
                            <path d="M2 6.5h12M5 1.5v3M11 1.5v3M5 9h2M9 9h2M5 11.5h2"></path>
                        </svg>
                        <span>November 12, 2025</span>
                        <i>/</i>
                        <span>{{ __('Operations') }}</span>
                    </div>
                    <h3 class="cap"><a href="/blog/pipeline-operations-in-oil-industry">{{ __('Pipeline Operations in Oil Industry') }}</a></h3>
                    <p>{{ __('There are many industries and organizations that depend on efficient systems to achieve sustainable growth and long-term success. From energy production and infrastructure development to industrial..') }}</p>
                    <a class="bp-more" href="/blog/pipeline-operations-in-oil-industry">{{ __('Read More') }} <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M2 8h12M9 3l5 5-5 5"></path></svg></a>
                </article>
                <article class="bp-card" data-page="2" style="display:none">
                    <a class="bp-img" href="/blog/industrial-automation-in-oil-operations"><img src="/assets/images/blog/blog-2.webp" alt="Industrial Automation in Oil Operations"/></a>
                    <div class="bp-meta">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true">
                            <rect x="2" y="3" width="12" height="11" rx="1"></rect>
                            <path d="M2 6.5h12M5 1.5v3M11 1.5v3M5 9h2M9 9h2M5 11.5h2"></path>
                        </svg>
                        <span>November 12, 2025</span>
                        <i>/</i>
                        <span>{{ __('Energy') }}</span>
                    </div>
                    <h3 class="cap"><a href="/blog/industrial-automation-in-oil-operations">{{ __('Industrial Automation in Oil Operations') }}</a></h3>
                    <p>{{ __('There are many industries and organizations that depend on efficient systems to achieve sustainable growth and long-term success. From energy production and infrastructure development to industrial..') }}</p>
                    <a class="bp-more" href="/blog/industrial-automation-in-oil-operations">{{ __('Read More') }} <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M2 8h12M9 3l5 5-5 5"></path></svg></a>
                </article>
                <article class="bp-card" data-page="2" style="display:none">
                    <a class="bp-img" href="/blog/oil-and-gas-safety-operations"><img src="/assets/images/blog/blog-3.webp" alt="Oil and Gas Safety Operations"/></a>
                    <div class="bp-meta">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true">
                            <rect x="2" y="3" width="12" height="11" rx="1"></rect>
                            <path d="M2 6.5h12M5 1.5v3M11 1.5v3M5 9h2M9 9h2M5 11.5h2"></path>
                        </svg>
                        <span>November 12, 2025</span>
                        <i>/</i>
                        <span>{{ __('Technology') }}</span>
                    </div>
                    <h3 class="cap"><a href="/blog/oil-and-gas-safety-operations">{{ __('Oil and Gas Safety Operations') }}</a></h3>
                    <p>{{ __('There are many industries and organizations that depend on efficient systems to achieve sustainable growth and long-term success. From energy production and infrastructure development to industrial..') }}</p>
                    <a class="bp-more" href="/blog/oil-and-gas-safety-operations">{{ __('Read More') }} <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M2 8h12M9 3l5 5-5 5"></path></svg></a>
                </article>
                <article class="bp-card" data-page="3" style="display:none">
                    <a class="bp-img" href="/blog/energy-transportation-and-pipeline"><img src="/assets/images/blog/blog-7.webp" alt="Energy Transportation and Pipeline"/></a>
                    <div class="bp-meta">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true">
                            <rect x="2" y="3" width="12" height="11" rx="1"></rect>
                            <path d="M2 6.5h12M5 1.5v3M11 1.5v3M5 9h2M9 9h2M5 11.5h2"></path>
                        </svg>
                        <span>November 12, 2025</span>
                        <i>/</i>
                        <span>{{ __('Onshore') }}</span>
                    </div>
                    <h3 class="cap"><a href="/blog/energy-transportation-and-pipeline">{{ __('Energy Transportation and Pipeline') }}</a></h3>
                    <p>{{ __('There are many industries and organizations that depend on efficient systems to achieve sustainable growth and long-term success. From energy production and infrastructure development to industrial..') }}</p>
                    <a class="bp-more" href="/blog/energy-transportation-and-pipeline">{{ __('Read More') }} <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M2 8h12M9 3l5 5-5 5"></path></svg></a>
                </article>
                <article class="bp-card" data-page="3" style="display:none">
                    <a class="bp-img" href="/blog/oil-exploration-and-drilling-operations"><img src="/assets/images/blog/blog-8.webp" alt="Oil Exploration and Drilling Operations"/></a>
                    <div class="bp-meta">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true">
                            <rect x="2" y="3" width="12" height="11" rx="1"></rect>
                            <path d="M2 6.5h12M5 1.5v3M11 1.5v3M5 9h2M9 9h2M5 11.5h2"></path>
                        </svg>
                        <span>November 10, 2025</span>
                        <i>/</i>
                        <span>{{ __('Drilling') }}</span>
                    </div>
                    <h3 class="cap"><a href="/blog/oil-exploration-and-drilling-operations">{{ __('Oil Exploration and Drilling Operations') }}</a></h3>
                    <p>{{ __('There are many industries and organizations that depend on efficient systems to achieve sustainable growth and long-term success. From energy production and infrastructure development to industrial..') }}</p>
                    <a class="bp-more" href="/blog/oil-exploration-and-drilling-operations">{{ __('Read More') }} <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M2 8h12M9 3l5 5-5 5"></path></svg></a>
                </article>
                <div class="pager" data-pager="true" data-pages="3">
                    <button class="on">1</button>
                    <button class="">2</button>
                    <button class="">3</button>
                    <button aria-label="Suivant"><svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M2 8h12M9 3l5 5-5 5"></path></svg></button>
                    <button aria-label="Dernière"><svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true"><path d="M3 8h8M8 5l3 3-3 3M13.500 3v10"></path></svg></button>
                </div>
            </div>
            <aside class="blog-side ">
                <div class="bs-widget">
                    <h4><svg width="16" height="16" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 1.5C10 1.5 4 8.2 4 12.2a6 6 0 0012 0C16 8.2 10 1.5 10 1.5zm-2.2 11a.8.8 0 11-1.6 0c0-1.7 1.2-3.2 2-4.2.3-.4.9-.1.7.4-.5 1.1-1.1 2.3-1.1 3.8z"></path></svg> {{ __('Search') }}</h4>
                    <form class="bs-search" action="#">
                        <input type="search" aria-label="Search"/>
                        <button type="button" aria-label="Search"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="13" cy="10.500" r="6"></circle><path d="M8.500 15l-5 5"></path></svg></button>
                    </form>
                </div>
                <div class="bs-widget">
                    <h4><svg width="16" height="16" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 1.5C10 1.5 4 8.2 4 12.2a6 6 0 0012 0C16 8.2 10 1.5 10 1.5zm-2.2 11a.8.8 0 11-1.6 0c0-1.7 1.2-3.2 2-4.2.3-.4.9-.1.7.4-.5 1.1-1.1 2.3-1.1 3.8z"></path></svg> {{ __('Latest Posts') }}</h4>
                    <ul class="bs-latest">
                        <li>
                            <a class="bs-thumb" href="/blog/oil-and-gas-operations-overview"><img src="/assets/images/blog/thumb-overview.webp" alt=""/></a>
                            <div>
                                <a class="bs-title" href="/blog/oil-and-gas-operations-overview">{{ __('Oil and Gas Operations Overview') }}</a>
                                <span class="bs-date"><svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true"><rect x="2" y="3" width="12" height="11" rx="1"></rect><path d="M2 6.5h12M5 1.5v3M11 1.5v3M5 9h2M9 9h2M5 11.5h2"></path></svg> November 12, 2025</span>
                            </div>
                        </li>
                        <li>
                            <a class="bs-thumb" href="/blog/oil-exploration-and-drilling-operations-2"><img src="/assets/images/blog/thumb-exploration.webp" alt=""/></a>
                            <div>
                                <a class="bs-title" href="/blog/oil-exploration-and-drilling-operations-2">{{ __('Oil Exploration and Drilling Operations') }}</a>
                                <span class="bs-date"><svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true"><rect x="2" y="3" width="12" height="11" rx="1"></rect><path d="M2 6.5h12M5 1.5v3M11 1.5v3M5 9h2M9 9h2M5 11.5h2"></path></svg> November 12, 2025</span>
                            </div>
                        </li>
                        <li>
                            <a class="bs-thumb" href="/blog/upstream-oil-and-gas-operations"><img src="/assets/images/blog/thumb-upstream.webp" alt=""/></a>
                            <div>
                                <a class="bs-title" href="/blog/upstream-oil-and-gas-operations">{{ __('Upstream Oil and Gas Operations') }}</a>
                                <span class="bs-date"><svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true"><rect x="2" y="3" width="12" height="11" rx="1"></rect><path d="M2 6.5h12M5 1.5v3M11 1.5v3M5 9h2M9 9h2M5 11.5h2"></path></svg> November 12, 2025</span>
                            </div>
                        </li>
                        <li>
                            <a class="bs-thumb" href="/blog/pipeline-operations-in-oil-industry"><img src="/assets/images/blog/thumb-pipeline.webp" alt=""/></a>
                            <div>
                                <a class="bs-title" href="/blog/pipeline-operations-in-oil-industry">{{ __('Pipeline Operations in Oil Industry') }}</a>
                                <span class="bs-date"><svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true"><rect x="2" y="3" width="12" height="11" rx="1"></rect><path d="M2 6.5h12M5 1.5v3M11 1.5v3M5 9h2M9 9h2M5 11.5h2"></path></svg> November 12, 2025</span>
                            </div>
                        </li>
                    </ul>
                </div>
                <div class="bs-widget">
                    <h4><svg width="16" height="16" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 1.5C10 1.5 4 8.2 4 12.2a6 6 0 0012 0C16 8.2 10 1.5 10 1.5zm-2.2 11a.8.8 0 11-1.6 0c0-1.7 1.2-3.2 2-4.2.3-.4.9-.1.7.4-.5 1.1-1.1 2.3-1.1 3.8z"></path></svg> {{ __('Categories') }}</h4>
                    <ul class="bs-cats">
                        <li><svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true"><path d="M3 13L13 3M5 3h8v8"></path></svg><a href="#">{{ __('Drilling') }}</a></li>
                        <li><svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true"><path d="M3 13L13 3M5 3h8v8"></path></svg><a href="#">{{ __('Energy') }}</a></li>
                        <li><svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true"><path d="M3 13L13 3M5 3h8v8"></path></svg><a href="#">{{ __('Onshore') }}</a></li>
                        <li><svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true"><path d="M3 13L13 3M5 3h8v8"></path></svg><a href="#">{{ __('Operations') }}</a></li>
                        <li><svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true"><path d="M3 13L13 3M5 3h8v8"></path></svg><a href="#">{{ __('Production') }}</a></li>
                        <li><svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true"><path d="M3 13L13 3M5 3h8v8"></path></svg><a href="#">{{ __('Refining') }}</a></li>
                        <li><svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true"><path d="M3 13L13 3M5 3h8v8"></path></svg><a href="#">{{ __('Technology') }}</a></li>
                    </ul>
                </div>
                <div class="bs-widget">
                    <h4><svg width="16" height="16" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 1.5C10 1.5 4 8.2 4 12.2a6 6 0 0012 0C16 8.2 10 1.5 10 1.5zm-2.2 11a.8.8 0 11-1.6 0c0-1.7 1.2-3.2 2-4.2.3-.4.9-.1.7.4-.5 1.1-1.1 2.3-1.1 3.8z"></path></svg> {{ __('Popular Tags') }}</h4>
                    <div class="bs-tags">
                        <a href="#">Fuelled</a>
                        <a href="#">HSE</a>
                        <a href="#">Industry</a>
                        <a href="#">Oil</a>
                        <a href="#">Pipeline</a>
                        <a href="#">Renew</a>
                        <a href="#">Safety</a>
                    </div>
                </div>
            </aside>
        </div>
    </section>
</main>
@endsection
