<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $siteName ?? 'BrightSteps Playschool' }} - @yield('title', 'Welcome')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300;400;500;600;700&family=Nunito:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body class="bg-soft">
    <nav class="navbar navbar-expand-lg navbar-light py-3 shadow-sm sticky-top bg-white">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">
                <span class="brand-pill">{{ $siteName ?? 'BrightSteps Playschool' }}</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto gap-lg-3">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('about') }}">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('admission') }}">Admission</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('activities') }}">Activities</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('events') }}">Events</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('results') }}">Results</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('contact') }}">Contact</a></li>
                </ul>
                <a class="btn btn-primary rounded-pill ms-lg-3" href="{{ route('admission') }}">Apply Now</a>
            </div>
        </div>
    </nav>

    <main>
        <div class="container mt-3">
            @include('partials.flash')
        </div>
        @yield('content')
    </main>

    <footer class="footer mt-5">
        <div class="container py-5">
            <div class="row g-4">
                <div class="col-md-4">
                    <h5 class="footer-title">{{ $siteName ?? 'BrightSteps Playschool' }}</h5>
                    <p class="text-muted">{{ $footerSettings['footer_tagline'] ?? 'A joyful learning space where every child feels safe, seen, and celebrated.' }}</p>
                    <div class="d-flex gap-3">
                        <a class="footer-icon" href="{{ $footerSettings['footer_instagram'] ?? '#' }}" target="_blank" rel="noopener">
                            <i class="bi bi-instagram"></i>
                        </a>
                        <a class="footer-icon" href="{{ $footerSettings['footer_facebook'] ?? '#' }}" target="_blank" rel="noopener">
                            <i class="bi bi-facebook"></i>
                        </a>
                        <a class="footer-icon" href="{{ $footerSettings['footer_youtube'] ?? '#' }}" target="_blank" rel="noopener">
                            <i class="bi bi-youtube"></i>
                        </a>
                    </div>
                </div>
                <div class="col-md-4">
                    <h6 class="footer-title">Quick Links</h6>
                    <ul class="list-unstyled footer-links">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="{{ route('about') }}">About</a></li>
                        <li><a href="{{ route('admission') }}">Admission</a></li>
                        <li><a href="{{ route('activities') }}">Activities</a></li>
                        <li><a href="{{ route('events') }}">Events</a></li>
                        <li><a href="{{ route('contact') }}">Contact</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h6 class="footer-title">Contact</h6>
                    <ul class="list-unstyled footer-contact">
                        <li><i class="bi bi-geo-alt"></i> {{ $footerSettings['footer_address'] ?? '12 Sunshine Street, Happy Town' }}</li>
                        <li><i class="bi bi-telephone"></i> {{ $footerSettings['footer_phone'] ?? '+1 555 234 5678' }}</li>
                        <li><i class="bi bi-envelope"></i> {{ $footerSettings['footer_email'] ?? 'hello@brightsteps.com' }}</li>
                        <li><i class="bi bi-clock"></i> {{ $footerSettings['footer_hours'] ?? 'Mon - Fri: 8:30 AM - 4:00 PM' }}</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="footer-bottom py-3">
            <div class="container d-flex flex-wrap justify-content-between align-items-center">
                <span class="small text-muted">© 2026 {{ $siteName ?? 'BrightSteps Playschool' }}. {{ $footerSettings['footer_copyright'] ?? 'All rights reserved.' }}</span>
                <span class="small text-muted">Made with care for early learners.</span>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/app.js') }}" defer></script>
</body>
</html>
