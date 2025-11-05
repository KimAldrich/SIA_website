@extends('layouts.app')
@section('title', 'FortiVine Tech — Where Technology and Sustainability Intertwined')

@section('content')
    {{-- Hero --}}
    <section class="section home-hero">
        <div class="container home-hero__wrap">
            <div class="home-hero__text">
                <h1 class="home-title">FortiVine Tech, Where Technology and Sustainability Intertwined</h1>
                <p class="home-sub">
                    We design sustainable technologies that integrate strength, adaptability, and responsibility for a
                    better future.
                </p>
                <div class="btn-row">
                    <a href="/services" class="btn btn-primary">See Our Solutions &amp; Impact</a>
                    <a href="/projects" class="btn btn-ghost">Explore Portfolio</a>
                    <a href="/contact#form" class="btn btn-ghost">Request a Custom Demo</a>
                </div>
            </div>
            <div class="home-hero__media" aria-hidden="true">
                <img src="https://placehold.co/720x460?text=FortiVine+Impact" alt="" class="home-hero__img">
            </div>
        </div>
    </section>

    {{-- Stats strip --}}
    <section class="section stats">
        <div class="container grid grid-3 stats-grid">
            <div class="stat">
                <div class="stat-value">120+</div>
                <div class="stat-label">Clients Served</div>
            </div>
            <div class="stat">
                <div class="stat-value">18%</div>
                <div class="stat-label">Avg. Footprint Reduction</div>
            </div>
            <div class="stat">
                <div class="stat-value">85+</div>
                <div class="stat-label">Projects Delivered</div>
            </div>
        </div>
    </section>

    {{-- Featured Services --}}
    <section class="section">
        <div class="container">
            <div class="section-head">
                <h2 class="section-title">Featured Services</h2>
                <a href="/services" class="link">View all services →</a>
            </div>

            <div class="grid grid-3">
                <article class="card svc">
                    <img src="https://placehold.co/640x360?text=Agriculture" alt="" class="svc-img">
                    <h3 class="svc-title">Agricultural Software</h3>
                    <p class="svc-desc">Waste reduction through data-driven resource planning and farm analytics.</p>
                </article>

                <article class="card svc">
                    <img src="https://placehold.co/640x360?text=Energy+Efficiency" alt="" class="svc-img">
                    <h3 class="svc-title">Energy-Efficient Solutions</h3>
                    <p class="svc-desc">Monitoring, forecasting, and carbon reporting for facilities.</p>
                </article>

                <article class="card svc">
                    <img src="https://placehold.co/640x360?text=Integration" alt="" class="svc-img">
                    <h3 class="svc-title">Software &amp; Integration</h3>
                    <p class="svc-desc">Custom platforms and legacy interoperability built for scale.</p>
                </article>
            </div>
        </div>
    </section>

    {{-- Recent Projects --}}
    <section class="section section-alt">
        <div class="container">
            <div class="section-head">
                <h2 class="section-title">Recent Projects</h2>
                <a href="/projects" class="link">See portfolio →</a>
            </div>

            <div class="grid grid-3">
                <article class="card proj">
                    <img src="https://placehold.co/640x360?text=Agri+Pilot" alt="" class="proj-img">
                    <h3 class="proj-title">WaterSense Pilot</h3>
                    <ul class="proj-stats">
                        <li><strong>15%</strong> water savings</li>
                        <li>3 farms</li>
                    </ul>
                </article>

                <article class="card proj">
                    <img src="https://placehold.co/640x360?text=Energy+Retrofit" alt="" class="proj-img">
                    <h3 class="proj-title">Energy Retrofit Suite</h3>
                    <ul class="proj-stats">
                        <li><strong>18%</strong> footprint reduction</li>
                        <li>4 facilities</li>
                    </ul>
                </article>

                <article class="card proj">
                    <img src="https://placehold.co/640x360?text=Urban+Planning" alt="" class="proj-img">
                    <h3 class="proj-title">Urban Planning Dashboard</h3>
                    <ul class="proj-stats">
                        <li>Mobility &amp; water</li>
                        <li>City-wide pilot</li>
                    </ul>
                </article>
            </div>
        </div>
    </section>

    {{-- Closing CTA --}}
    <section class="home-hero">
        <div class="container cta-wrap">
            <div>
                <h3 class="cta-title">Ready to measure real environmental impact?</h3>
                <p class="cta-sub">Book a 20-minute discovery call. We’ll map your ROI &amp; sustainability goals.</p>
            </div>
            <a href="/contact#form" class="btn btn-primary btn-lg">Book a consultation</a>
        </div>
    </section>
@endsection