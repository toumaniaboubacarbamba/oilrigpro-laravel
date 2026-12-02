@extends('layouts.app')

@section('title', 'Field Engineering and Technical Support – Oilrigpro')

@section('content')
<main>
    <section class="page-banner ">
        <div class="page-banner-inner">
            <h1>Field Engineering and Technical Support</h1>
        </div>
        <div class="page-banner-line"></div>
        <div class="page-banner-inner">
            <nav class="crumbs" aria-label="Breadcrumb"><a href="/">Home</a><span class="crumb"><svg width="10" height="10" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true">
                        <path d="M4 2l4 4-4 4"></path>
                    </svg><a href="/service">Service</a></span><span class="crumb"><svg width="10" height="10" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true">
                        <path d="M4 2l4 4-4 4"></path>
                    </svg><em>Field Engineering and Technical Support</em></span></nav>
        </div>
    </section>
    <section class="svc-detail">
        <div class="container svc-detail-grid full">
            <div class="svc-main"><img class="svc-hero-img" src="/images/svc-5.webp" alt="Field Engineering and Technical Support" />
                <h3>Integrated Offshore &amp; Oilfield Operations</h3>
                <p>Our offshore drilling and oilfield services are engineered to support safe, efficient, and high-performance energy production. We manage exploration planning, rig deployment, well operations, and infrastructure maintenance with technical expertise and operational discipline.</p>
                <p>We deliver end-to-end offshore and oilfield service solutions focused on operational excellence and long-term performance. From site evaluation and rig mobilization to drilling execution and production management, our specialists oversee every stage with precision and control. Through advanced technology integration and strict safety standards, we maintain consistent output, minimize risk, and ensure dependable operations across challenging offshore and gas field environments.</p>
                <div class="steps">
                    <div class="step ">
                        <div class="step-head"><span class="step-n">01 .</span>
                            <h5>Exploration &amp; Site Development</h5>
                        </div>
                        <p>We conduct detailed geological assessments and site planning to ensure efficient resource extraction and operational readiness from day one.</p>
                    </div>
                    <div class="step rowline">
                        <div class="step-head"><span class="step-n">02 .</span>
                            <h5>Offshore Drilling Operations</h5>
                        </div>
                        <p>Our advanced drilling solutions are designed to enhance precision, safety, and performance in complex offshore environments.</p>
                    </div>
                    <div class="step ">
                        <div class="step-head"><span class="step-n">03 .</span>
                            <h5>Processing Management</h5>
                        </div>
                        <p>We optimize hydrocarbon production systems to improve output efficiency while maintaining strict safety and standards.</p>
                    </div>
                    <div class="step ">
                        <div class="step-head"><span class="step-n">04 .</span>
                            <h5>Maintenance &amp; Asset Integrity</h5>
                        </div>
                        <p>Our preventive maintenance and asset monitoring solutions ensure long-term operational reliability and reduced downtime.</p>
                    </div>
                </div>
                <h3 class="faq-h">Frequently Asked Questions</h3>
                <div class="svc-faq">
                    <div class="sf-item open"><button class="sf-head" aria-expanded="true"><span>1. What services do you provide for offshore oil rigs?</span><i aria-hidden="true"></i></button>
                        <div class="sf-body">
                            <p>We provide drilling support, rig maintenance, production optimization, and operational management services. Our team ensures safe, efficient, and uninterrupted offshore performance. We focus on maximizing output while minimizing operational risks.</p>
                        </div>
                    </div>
                    <div class="sf-item "><button class="sf-head" aria-expanded="false"><span>2. How do you ensure safety on oil rig operations?</span><i aria-hidden="true"></i></button>
                        <div class="sf-body">
                            <p>We apply strict international HSE standards, continuous crew training, regular audits and on-site safety supervision on every project.</p>
                        </div>
                    </div>
                    <div class="sf-item "><button class="sf-head" aria-expanded="false"><span>3. Do you handle natural gas production facilities?</span><i aria-hidden="true"></i></button>
                        <div class="sf-body">
                            <p>Yes. We support natural gas production facilities from planning and commissioning to day-to-day operations and maintenance.</p>
                        </div>
                    </div>
                    <div class="sf-item "><button class="sf-head" aria-expanded="false"><span>4. What makes your oil and gas solutions reliable?</span><i aria-hidden="true"></i></button>
                        <div class="sf-body">
                            <p>Proven engineering expertise, disciplined project management and advanced monitoring technology keep our operations consistent and dependable.</p>
                        </div>
                    </div>
                    <div class="sf-item "><button class="sf-head" aria-expanded="false"><span>5. Can you manage large-scale offshore drilling projects?</span><i aria-hidden="true"></i></button>
                        <div class="sf-body">
                            <p>Absolutely. Our specialists oversee every stage of large offshore drilling projects with precision, control and strict quality standards.</p>
                        </div>
                    </div>
                    <div class="sf-item "><button class="sf-head" aria-expanded="false"><span>6. What types of oil rigs do you support?</span><i aria-hidden="true"></i></button>
                        <div class="sf-body">
                            <p>We support jack-up, semi-submersible and fixed platform rigs, as well as onshore drilling installations.</p>
                        </div>
                    </div>
                </div>
                <div class="svc-nav"><a class="prev-btn" href="/service/offshore-oil-and-gas-support-services"><svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true">
                            <path d="M13 13L3 3M11 3H3v8"></path>
                        </svg> Offshore Oil and Gas Support Services</a><a class="prev-btn" href="/service/oil-and-gas-safety-compliance-services">Oil and Gas Safety Compliance Services <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true">
                            <path d="M3 13L13 3M5 3h8v8"></path>
                        </svg></a></div>
            </div>
        </div>
    </section>
</main>
@endsection
