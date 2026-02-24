@extends('layouts.app')

@section('title', 'Home')

@section('content')
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0 fade-up">
                <span class="badge hero-badge">Play. Learn. Grow.</span>
                <h1 class="display-4 fw-bold hero-title">A joyful start for little learners</h1>
                <p class="lead text-muted">{{ $siteName ?? 'BrightSteps Playschool' }} blends caring teachers, creative learning, and safe spaces to help every child shine.</p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="{{ route('admission') }}" class="btn btn-primary btn-lg rounded-pill">Start Admission</a>
                    <a href="{{ route('about') }}" class="btn btn-outline-primary btn-lg rounded-pill">Know More</a>
                </div>
            </div>
            <div class="col-lg-6 fade-up">
                <div class="hero-card">
                    <div class="hero-card-inner">
                        <h5 class="mb-3">Today at {{ $siteName ?? 'BrightSteps Playschool' }}</h5>
                        <ul class="list-unstyled mb-0">
                            <li class="d-flex align-items-center gap-2 mb-2"><i class="bi bi-stars text-warning"></i> Story time and puppet show</li>
                            <li class="d-flex align-items-center gap-2 mb-2"><i class="bi bi-brush text-success"></i> Art & craft corner</li>
                            <li class="d-flex align-items-center gap-2"><i class="bi bi-balloon-heart text-danger"></i> Outdoor play and music</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-space">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 fade-up">
                <h2 class="section-title">About Our Playschool</h2>
                <p class="text-muted">We nurture curiosity with gentle routines, joyful exploration, and personal attention. Our classrooms are bright, safe, and designed for little hands and big imaginations.</p>
                <a href="{{ route('about') }}" class="btn btn-link fw-semibold">Learn about our vision <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="col-lg-6 fade-up">
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="info-card hover-lift">
                            <i class="bi bi-heart-fill"></i>
                            <h5 class="mt-3">Caring Teachers</h5>
                            <p>Warm, attentive educators who celebrate every milestone.</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="info-card hover-lift">
                            <i class="bi bi-shield-check"></i>
                            <h5 class="mt-3">Safe Environment</h5>
                            <p>Secure campus with clean, child-friendly spaces.</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="info-card hover-lift">
                            <i class="bi bi-lightbulb"></i>
                            <h5 class="mt-3">Creative Learning</h5>
                            <p>Hands-on activities that spark confidence and curiosity.</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="info-card hover-lift">
                            <i class="bi bi-emoji-smile"></i>
                            <h5 class="mt-3">Happy Community</h5>
                            <p>Supportive environment for parents and children alike.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-space bg-light">
    <div class="container">
        <div class="text-center mb-5 fade-up">
            <h2 class="section-title">Highlights</h2>
            <p class="text-muted">Everything a young learner needs to thrive.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4 fade-up">
                <div class="highlight-card hover-lift">
                    <i class="bi bi-shield-check"></i>
                    <h5>Safe Environment</h5>
                    <p>Childproofed spaces, secure entry, and caring staff.</p>
                </div>
            </div>
            <div class="col-md-4 fade-up">
                <div class="highlight-card hover-lift">
                    <i class="bi bi-mortarboard"></i>
                    <h5>Qualified Teachers</h5>
                    <p>Experienced educators who adapt to every child's pace.</p>
                </div>
            </div>
            <div class="col-md-4 fade-up">
                <div class="highlight-card hover-lift">
                    <i class="bi bi-palette"></i>
                    <h5>Fun Learning</h5>
                    <p>Stories, music, art, and movement woven into daily plans.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-space">
    <div class="container">
        <div class="cta-banner fade-up">
            <div>
                <h3 class="mb-2">Ready for admission?</h3>
                <p class="mb-0">Start your child's joyful journey with us today.</p>
            </div>
            <a href="{{ route('admission') }}" class="btn btn-dark rounded-pill">Apply Now</a>
        </div>
    </div>
</section>
@endsection
