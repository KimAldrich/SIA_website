{{-- resources/views/about.blade.php --}}
@extends('layouts.app')
@section('title', 'About — FortiVine Tech')

@section('content')
    <section class="section home-hero" itemscope itemtype="https://schema.org/Organization">
        <div class="container">
            <div class="home-hero__wrap">
                <div class="home-hero__text">
                    <h1 class="home-title" itemprop="name">Where Technology and Sustainability Intertwined</h1>
                    <p class="about-sub">
                        FortiVine Tech is a purpose-driven technology company dedicated to designing a resilient future. We
                        were founded to tackle global sustainability concerns head-on by creating integrated, adaptable, and
                        data-driven digital solutions.
                    </p>
                    <meta itemprop="url" content="{{ url('/') }}">
                </div>
                <div class="home-hero__media" aria-hidden="true">
                    <img src="https://placehold.co/640x420?text=FortiVine+Labs" alt="" class="about-hero__img">
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container grid grid-2 about-panels">
            <article class="panel">
                <h2 class="panel-title">Mission</h2>
                <p>
                    To design sustainable technologies that integrate strength, adaptability, and responsibility for a
                    better future.
                </p>
            </article>
            <article class="panel">
                <h2 class="panel-title">Vision</h2>
                <p>
                    To become the leading innovator in environmentally conscious innovation across the globe, defining the
                    future where sustainable development and digital advancement coexist seamlessly.
                </p>
            </article>
        </div>
    </section>

    <section class="section values">
        <div class="container">
            <div class="section-head">
                <h2 class="section-title">Core Values</h2>
                <p class="section-sub">What guides every decision we make.</p>
            </div>

            <div class="values-grid">
                <article class="value-card">
                    <div class="value-icon">
                        <!-- checkmark -->
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path
                                d="M20.3 5.7a1 1 0 0 1 0 1.4l-10 10a1 1 0 0 1-1.4 0l-5-5a1 1 0 1 1 1.4-1.4l4.3 4.29L18.9 5.7a1 1 0 0 1 1.4 0z" />
                        </svg>
                    </div>
                    <h3 class="value-title">Accountability</h3>
                    <p class="value-text">
                        We measure outcomes and own the results—environmental, social, and operational.
                    </p>
                </article>

                <article class="value-card">
                    <div class="value-icon">
                        <!-- gear -->
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path
                                d="M19.14 12.94a7.964 7.964 0 0 0 .06-.94c0-.32-.02-.63-.06-.94l2.03-1.58a.5.5 0 0 0 .12-.64l-1.92-3.32a.5.5 0 0 0-.6-.22l-2.39.96a7.29 7.29 0 0 0-1.62-.94l-.36-2.54a.5.5 0 0 0-.5-.42h-3.84a.5.5 0 0 0-.5.42l-.36 2.54c-.58.22-1.12.53-1.62.94l-2.39-.96a.5.5 0 0 0-.6.22L2.65 7.84a.5.5 0 0 0 .12.64l2.03 1.58c-.04.31-.06.62-.06.94 0 .32.02.63.06.94L2.77 14.52a.5.5 0 0 0-.12.64l1.92 3.32c.13.22.39.31.6.22l2.39-.96c.5.41 1.04.72 1.62.94l.36 2.54c.05.24.26.42.5.42h3.84c.24 0 .45-.18.5-.42l.36-2.54c.58-.22 1.12-.53 1.62-.94l2.39.96c.21.09.47 0 .6-.22l1.92-3.32a.5.5 0 0 0-.12-.64l-2.03-1.58ZM12 15.5a3.5 3.5 0 1 1 0-7 3.5 3.5 0 0 1 0 7Z" />
                        </svg>
                    </div>
                    <h3 class="value-title">Innovation</h3>
                    <p class="value-text">
                        We iterate rapidly to deliver practical, sustainable technology at scale.
                    </p>
                </article>

                <article class="value-card">
                    <div class="value-icon">
                        <!-- sprout -->
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path
                                d="M12 22a1 1 0 0 1-1-1v-6.38C6.83 14.25 4 11.22 4 7.5V6h1.5C9.1 6 12 8.9 12 12.5V21a1 1 0 0 1-1 1Zm2-10.5c0-3.6 2.9-6.5 6.5-6.5H22v1.5c0 3.72-2.83 6.75-6.5 6.75H14Z" />
                        </svg>
                    </div>
                    <h3 class="value-title">Environmental Responsibility</h3>
                    <p class="value-text">
                        We build for long-term impact—reducing waste and resource footprints.
                    </p>
                </article>
            </div>
        </div>
    </section>


    <section class="section founders">
        <div class="container">
            <h2 class="section-title">Founders</h2>

            @php
                $founders = [
                    [
                        'name' => 'Kim Aldrich Andrada',
                        'role' => 'Chief Executive Officer',
                        'img' => asset('images/founders/kim-andrada.jpg'),
                        'alt' => 'Portrait of Kim Aldrich Andrada',
                        'blurb' => 'Leads FortiVine Tech’s strategic direction, operations, and partnerships. Oversees company growth and ensures alignment with the company’s mission and values.',
                    ],
                    [
                        'name' => 'Vince Allen Baniago',
                        'role' => 'Chief Technology Officer',
                        'img' => asset('images/founders/vince-baniago.jpg'),
                        'alt' => 'Portrait of Vince Allen Baniago',
                        'blurb' => 'Heads the design and implementation of sustainable digital solutions. Focuses on innovation, system architecture, and green technology development.',
                    ],
                    [
                        'name' => 'Krisha Mae Daban',
                        'role' => 'Chief Sustainability Officer',
                        'img' => asset('images/founders/krisha-daban.jpg'),
                        'alt' => 'Portrait of Krisha Mae Daban',
                        'blurb' => 'Ensures environmental integrity across all projects. Directs sustainability strategies, research initiatives, and eco-focused partnerships.',
                    ],
                ];
            @endphp

            <div class="founder-grid">
                @foreach($founders as $f)
                    <article class="card founder-card" itemscope itemtype="https://schema.org/Person">
                        <figure class="founder-media">
                            <img src="{{ $f['img'] }}" alt="{{ $f['alt'] }}" class="founder-photo" loading="lazy"
                                itemprop="image">
                        </figure>

                        <div class="founder-meta">
                            <div class="founder-name" itemprop="name">{{ $f['name'] }}</div>
                            <div class="founder-role" itemprop="jobTitle">{{ $f['role'] }}</div>
                            <p class="founder-blurb" itemprop="description">{{ $f['blurb'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section timeline">
        <div class="container">
            <h2 class="section-title">Our Story</h2>
            <ol class="timeline-list">
                <li class="timeline-item">
                    <div class="dot"></div>
                    <div class="time">2022</div>
                    <div class="desc">
                        Genesis and initial establishment. Early prototypes focused on resource tracking and ROSI pilot.
                    </div>
                </li>
                <li class="timeline-item">
                    <div class="dot"></div>
                    <div class="time">2023</div>
                    <div class="desc">
                        Product 1.0 launches; entry into the energy sector and expansion into urban planning.
                    </div>
                </li>
                <li class="timeline-item">
                    <div class="dot"></div>
                    <div class="time">2024</div>
                    <div class="desc">
                        WaterSense Project achieves <strong>15% water reduction</strong> across pilot sites.
                        <em>“We ship sustainable value, not just code.”</em> — Kim Aldrich
                    </div>
                </li>
            </ol>
        </div>
    </section>
@endsection