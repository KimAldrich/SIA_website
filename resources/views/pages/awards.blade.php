@extends('layouts.app')
@section('title', 'Awards — FortiVine Tech')

@section('content')
    <section class="home-hero">
        <h1 class="page-title">Awards & Recognitions</h1>
        <p class="lead">
            These recognitions underscore our commitment to being an accountable and innovative leader in the
            sustainable technology sector.
        </p>
    </section>
    <section class="section">
        <div class="container">


            <div class="grid grid-2 awards">
                {{-- Award #1 --}}
                <article class="card award-card">
                    <img src="https://placehold.co/600x400?text=GreenTech+Innovation+Award+20XX"
                        alt="GreenTech Innovation Award certificate" class="award-image">
                    <h3 class="award-title">GreenTech Innovation Award 20XX</h3>
                    <p class="award-summary">
                        Recognized for pioneering the most adaptable energy-efficient software solution for commercial
                        buildings. This award highlights FortiVine’s dedication to optimizing energy performance through
                        intelligent, sustainable design.
                    </p>
                </article>

                {{-- Award #2 --}}
                <article class="card award-card">
                    <img src="https://placehold.co/600x400?text=Sustainable+Business+of+the+Year+20XX"
                        alt="Sustainable Business of the Year award" class="award-image">
                    <h3 class="award-title">Sustainable Business of the Year 20XX</h3>
                    <p class="award-summary">
                        Awarded for FortiVine Tech’s unwavering commitment to environmental responsibility and integration
                        of green practices into all levels of operation — from development to deployment.
                    </p>
                </article>

                {{-- Placeholder awards for future research --}}
                <article class="card award-card">
                    <img src="https://placehold.co/600x400?text=Pending+Award+Research" alt="Award placeholder"
                        class="award-image">
                    <h3 class="award-title">Pending Recognition — Technology Category</h3>
                    <p class="award-summary">
                        Placeholder for upcoming award research related to FortiVine's contributions in clean technology,
                        AI for sustainability, or carbon footprint analytics.
                    </p>
                </article>

                <article class="card award-card">
                    <img src="https://placehold.co/600x400?text=Innovation+Excellence+Award"
                        alt="Innovation Excellence Award placeholder" class="award-image">
                    <h3 class="award-title">Innovation Excellence Award (TBA)</h3>
                    <p class="award-summary">
                        Reserved for future recognition in the innovation and R&D categories. To be updated once
                        confirmation
                        and certificates are received.
                    </p>
                </article>
            </div>

        </div>
    </section>
@endsection