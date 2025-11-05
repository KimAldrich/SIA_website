<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>@yield('title', 'FortiVine Tech')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <header class="site-header">
        <nav class="site-nav">
            <div class="nav-content">
                <a href="/" class="logo-wrap">
                    <img src="{{ asset('images/fortivine-logo.png') }}" alt="FortiVine Tech Logo" class="logo-img">
                    <span class="logo-text">FortiVine Tech</span>
                </a>

                <!-- Mobile toggle (no JS) -->
                <input type="checkbox" id="nav-toggle" class="nav-toggle" aria-hidden="true">
                <label for="nav-toggle" class="nav-burger" aria-label="Toggle navigation"
                    aria-controls="primary-nav"></label>

                <ul id="primary-nav" class="nav-list">
                    <li><a href="/">Home</a></li>
                    <li><a href="/about">About</a></li>
                    <li><a href="/services">Services</a></li>
                    <li><a href="/projects">Portfolio</a></li>
                    <li><a href="/testimonials">Testimonials</a></li>
                    <li><a href="/partners">Partners</a></li>
                    <li><a href="/events">Events</a></li>
                    <li><a href="/customer-service">Customer Service</a></li>
                    <li><a href="/contact">Contact</a></li>
                    <li><a href="/awards">Awards</a></li>
                </ul>

                <form class="nav-search" action="/search" method="get" role="search">
                    <input type="search" class="nav-search__input" name="q" value="{{ request('q') }}"
                        placeholder="Search projects, services…" aria-label="Search FortiVine" required>
                    <button class="nav-search__btn" aria-label="Search">
                        🔎
                    </button>
                </form>

            </div>
        </nav>
    </header>

    <main class="container">
        @yield('content')
    </main>

    <footer>
        © {{ date('Y') }} FortiVine Tech — Where Technology and Sustainability Intertwined
    </footer>

</body>

</html>