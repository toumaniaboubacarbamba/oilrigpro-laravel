@extends('layouts.app')

@section('title', __('Blog Grid-4') . ' – Cranium Energy Services')

@section('content')
<main>
    <section class="page-banner ">
        <div class="page-banner-inner">
            <h1>{{ __('Blog Grid-4') }}</h1>
        </div>
        <div class="page-banner-line"></div>
        <div class="page-banner-inner">
            <nav class="crumbs" aria-label="Breadcrumb">
                <a href="/">{{ __('Home') }}</a>
                <span class="crumb"><svg width="10" height="10" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true"><path d="M4 2l4 4-4 4"></path></svg><em>{{ __('Blog Grid-4') }}</em></span>
            </nav>
        </div>
    </section>
    <section class="bg-wrap bg-4">
        <div class="container bg-grid">
            <div class="reveal bg-item" style="transition-delay:0ms">
                <a class="bg-img" href="/blog/oil-exploration-and-drilling-operations"><img src="/assets/images/blog/blog-8.webp" alt="Oil Exploration and Drilling Operations"/></a>
                <div class="bg-meta">
                    <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true">
                        <rect x="2" y="3" width="12" height="11" rx="1"></rect>
                        <path d="M2 6.5h12M5 1.5v3M11 1.5v3M5 9h2M9 9h2M5 11.5h2"></path>
                    </svg>
                    <span>November 10, 2025</span>
                </div>
                <h3><a href="/blog/oil-exploration-and-drilling-operations">{{ __('Oil Exploration and Drilling Operations') }}</a></h3>
            </div>
            <div class="reveal bg-item" style="transition-delay:90ms">
                <a class="bg-img" href="/blog/energy-transportation-and-pipeline"><img src="/assets/images/blog/blog-7.webp" alt="Energy Transportation and Pipeline"/></a>
                <div class="bg-meta">
                    <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true">
                        <rect x="2" y="3" width="12" height="11" rx="1"></rect>
                        <path d="M2 6.5h12M5 1.5v3M11 1.5v3M5 9h2M9 9h2M5 11.5h2"></path>
                    </svg>
                    <span>November 12, 2025</span>
                </div>
                <h3><a href="/blog/energy-transportation-and-pipeline">{{ __('Energy Transportation and Pipeline') }}</a></h3>
            </div>
            <div class="reveal bg-item" style="transition-delay:180ms">
                <a class="bg-img" href="/blog/oil-and-gas-safety-operations"><img src="/assets/images/blog/blog-3.webp" alt="Oil and Gas Safety Operations"/></a>
                <div class="bg-meta">
                    <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true">
                        <rect x="2" y="3" width="12" height="11" rx="1"></rect>
                        <path d="M2 6.5h12M5 1.5v3M11 1.5v3M5 9h2M9 9h2M5 11.5h2"></path>
                    </svg>
                    <span>November 12, 2025</span>
                </div>
                <h3><a href="/blog/oil-and-gas-safety-operations">{{ __('Oil and Gas Safety Operations') }}</a></h3>
            </div>
            <div class="reveal bg-item" style="transition-delay:270ms">
                <a class="bg-img" href="/blog/industrial-automation-in-oil-operations"><img src="/assets/images/blog/blog-2.webp" alt="Industrial Automation in Oil Operations"/></a>
                <div class="bg-meta">
                    <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true">
                        <rect x="2" y="3" width="12" height="11" rx="1"></rect>
                        <path d="M2 6.5h12M5 1.5v3M11 1.5v3M5 9h2M9 9h2M5 11.5h2"></path>
                    </svg>
                    <span>November 12, 2025</span>
                </div>
                <h3><a href="/blog/industrial-automation-in-oil-operations">{{ __('Industrial Automation in Oil Operations') }}</a></h3>
            </div>
            <div class="reveal bg-item" style="transition-delay:0ms">
                <a class="bg-img" href="/blog/pipeline-operations-in-oil-industry"><img src="/assets/images/blog/blog-1.webp" alt="Pipeline Operations in Oil Industry"/></a>
                <div class="bg-meta">
                    <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true">
                        <rect x="2" y="3" width="12" height="11" rx="1"></rect>
                        <path d="M2 6.5h12M5 1.5v3M11 1.5v3M5 9h2M9 9h2M5 11.5h2"></path>
                    </svg>
                    <span>November 12, 2025</span>
                </div>
                <h3><a href="/blog/pipeline-operations-in-oil-industry">{{ __('Pipeline Operations in Oil Industry') }}</a></h3>
            </div>
            <div class="reveal bg-item" style="transition-delay:90ms">
                <a class="bg-img" href="/blog/upstream-oil-and-gas-operations"><img src="/assets/images/blog/blog-6.webp" alt="Upstream Oil and Gas Operations"/></a>
                <div class="bg-meta">
                    <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true">
                        <rect x="2" y="3" width="12" height="11" rx="1"></rect>
                        <path d="M2 6.5h12M5 1.5v3M11 1.5v3M5 9h2M9 9h2M5 11.5h2"></path>
                    </svg>
                    <span>November 12, 2025</span>
                </div>
                <h3><a href="/blog/upstream-oil-and-gas-operations">{{ __('Upstream Oil and Gas Operations') }}</a></h3>
            </div>
            <div class="reveal bg-item" style="transition-delay:180ms">
                <a class="bg-img" href="/blog/oil-exploration-and-drilling-operations-2"><img src="/assets/images/blog/blog-5.webp" alt="Oil Exploration and Drilling Operations"/></a>
                <div class="bg-meta">
                    <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true">
                        <rect x="2" y="3" width="12" height="11" rx="1"></rect>
                        <path d="M2 6.5h12M5 1.5v3M11 1.5v3M5 9h2M9 9h2M5 11.5h2"></path>
                    </svg>
                    <span>November 12, 2025</span>
                </div>
                <h3><a href="/blog/oil-exploration-and-drilling-operations-2">{{ __('Oil Exploration and Drilling Operations') }}</a></h3>
            </div>
            <div class="reveal bg-item" style="transition-delay:270ms">
                <a class="bg-img" href="/blog/oil-and-gas-operations-overview"><img src="/assets/images/blog/blog-4.webp" alt="Oil and Gas Operations Overview"/></a>
                <div class="bg-meta">
                    <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true">
                        <rect x="2" y="3" width="12" height="11" rx="1"></rect>
                        <path d="M2 6.5h12M5 1.5v3M11 1.5v3M5 9h2M9 9h2M5 11.5h2"></path>
                    </svg>
                    <span>November 12, 2025</span>
                </div>
                <h3><a href="/blog/oil-and-gas-operations-overview">{{ __('Oil and Gas Operations Overview') }}</a></h3>
            </div>
        </div>
    </section>
</main>
@endsection
