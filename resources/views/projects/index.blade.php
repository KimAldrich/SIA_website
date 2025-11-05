@extends('layouts.app')
@section('title', 'Portfolio — FortiVine Tech')

@section('content')
    {{-- HERO --}}
    <section class="home-hero">
        <div class="container">
            <h1 class="portfolio-title">Recent Projects</h1>
            <p class="portfolio-sub">
                A selection of outcome-driven work across energy, agriculture, and civic innovation—built with
                accountability and measurable environmental impact.
            </p>
        </div>
    </section>

    {{-- OPTIONAL FILTERS (static links or hook up to query strings) --}}
    <section class="section">
        <div class="container">
            <nav class="filters">
                <a href="{{ url('/projects') }}" class="filter is-active">All</a>
                <a href="{{ url('/projects?type=energy') }}" class="filter">Energy</a>
                <a href="{{ url('/projects?type=agri') }}" class="filter">Agriculture</a>
                <a href="{{ url('/projects?type=civic') }}" class="filter">Civic Tech</a>
                <a href="{{ url('/projects?type=analytics') }}" class="filter">Analytics</a>
            </nav>

            {{-- GRID --}}
            <div class="projects-grid">
                @php
                    // If you’re not passing $projects from a controller yet, these placeholders render nicely.
                    $sample = collect([
                        [
                            'title' => 'GridSense: Energy Optimization Suite',
                            'cover' => 'https://images.unsplash.com/photo-1558443957-d056622df610?q=80&w=1600&auto=format&fit=crop',
                            'summary' => 'Demand forecasting + smart alerts lowered peak usage 12% across 37 facilities.',
                            'chips' => ['Energy', '12% kWh down', 'Scope-2 CO₂↓'],
                            'stats' => ['kWh saved' => '1.3M', 'Sites' => '37'],
                            'slug' => 'gridsense',
                        ],
                        [
                            'title' => 'AgriFlow: Precision Irrigation',
                            'cover' => 'https://images.unsplash.com/photo-1500937386664-56f3d84bd6f5?q=80&w=1600&auto=format&fit=crop',
                            'summary' => 'Soil telemetry + weather models cut water use by 22% during dry season.',
                            'chips' => ['Agriculture', '22% water down', 'Telemetry'],
                            'stats' => ['Hectares' => '1,240', 'Farms' => '58'],
                            'slug' => 'agriflow',
                        ],
                        [
                            'title' => 'CivicSight: Pollution Insights',
                            'cover' => 'https://images.unsplash.com/photo-1542282088-72c9c27ed0cd?q=80&w=1600&auto=format&fit=crop',
                            'summary' => 'Low-cost sensors mapped PM2.5 hotspots, informing traffic policy updates.',
                            'chips' => ['Civic Tech', 'Air Quality', 'PM2.5'],
                            'stats' => ['Sensors' => '320', 'Reports' => '19'],
                            'slug' => 'civicsight',
                        ],
                        [
                            'title' => 'FootprintIQ: ESG Analytics',
                            'cover' => 'https://images.unsplash.com/photo-1520607162513-77705c0f0d4a?q=80&w=1600&auto=format&fit=crop',
                            'summary' => 'Unified data layer + dashboards for real-time Scope 1–3 visibility.',
                            'chips' => ['Analytics', 'ESG', 'Dashboards'],
                            'stats' => ['Data sources' => '47', 'KPIs' => '120+'],
                            'slug' => 'footprintiq',
                        ],
                        [
                            'title' => 'ColdChain: Smart Refrigeration',
                            'cover' => 'https://images.unsplash.com/photo-1473341304170-971dccb5ac1e?q=80&w=1600&auto=format&fit=crop',
                            'summary' => 'Anomaly detection prevented spoilage and cut compressor run-time by 15%.',
                            'chips' => ['Energy', 'IoT', 'Anomaly detection'],
                            'stats' => ['Sites' => '112', 'CO₂e saved' => '780t'],
                            'slug' => 'coldchain',
                        ],
                        [
                            'title' => 'WasteWatch: Materials Intelligence',
                            'cover' => 'https://images.unsplash.com/photo-1501286353178-1ec881214838?q=80&w=1600&auto=format&fit=crop',
                            'summary' => 'Computer vision on sorting lines raised recycling yield by 9.7%.',
                            'chips' => ['Analytics', 'CV', 'Materials'],
                            'stats' => ['Lines' => '14', 'Yield ↑' => '9.7%'],
                            'slug' => 'wastewatch',
                        ],
                    ]);
                    $list = isset($projects) ? $projects : $sample;
                @endphp

                @foreach($list as $p)
                    <article class="project-card">
                        <a href="{{ url('/projects/' . ($p['slug'] ?? Str::slug($p['title']))) }}" class="project-media">
                            <img class="project-thumb" src="{{ $p['cover'] }}" alt="{{ $p['title'] }} cover image"
                                loading="lazy">
                            <div class="project-overlay"></div>
                            <div class="project-badges">
                                @foreach(($p['chips'] ?? []) as $c)
                                    <span class="chip">{{ $c }}</span>
                                @endforeach
                            </div>
                        </a>

                        <div class="project-body">
                            <h3 class="project-title">
                                <a href="{{ url('/projects/' . ($p['slug'] ?? Str::slug($p['title']))) }}">{{ $p['title'] }}</a>
                            </h3>
                            <p class="project-summary">{{ $p['summary'] ?? '' }}</p>

                            @if(!empty($p['stats']))
                                <div class="project-stats">
                                    @foreach($p['stats'] as $k => $v)
                                        <div class="stat">
                                            <div class="stat-v">{{ $v }}</div>
                                            <div class="stat-k">{{ $k }}</div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            <div class="project-cta">
                                <a class="btn btn-ghost"
                                    href="{{ url('/projects/' . ($p['slug'] ?? Str::slug($p['title']))) }}">View case study</a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            {{-- PAGINATION (if using Laravel paginator) --}}
            @if(isset($projects))
            <div class="pagination">{{ $projects->links() }}</div> @endif
        </div>
    </section>

    {{-- CTA BAND --}}
    <section class="home-hero">
        <div class="container cta-wrap">
            <div>
                <h3 class="cta-title">Have a sustainability target to hit?</h3>
                <p class="cta-sub">Let’s design a measurable path to get there—without bloated tooling.</p>
            </div>
            <a class="btn btn-primary btn-lg" href="/contact">Start a project</a>
        </div>
    </section>
@endsection