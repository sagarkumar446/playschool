@extends('layouts.app')

@section('title', 'About')

@section('content')
<section class="section-space">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 fade-up">
                <h2 class="section-title">Our Vision & Mission</h2>
                <p class="text-muted">We believe every child deserves a warm, inspiring start. Our mission is to foster confidence, curiosity, and kindness through play-based learning in a safe and joyful environment.</p>
                <div class="mt-4">
                    <div class="d-flex gap-3 align-items-start mb-3">
                        <i class="bi bi-bullseye text-primary fs-4"></i>
                        <div>
                            <h6 class="mb-1">Vision</h6>
                            <p class="text-muted mb-0">To be a nurturing space where every child feels loved, safe, and excited to learn.</p>
                        </div>
                    </div>
                    <div class="d-flex gap-3 align-items-start">
                        <i class="bi bi-flag text-primary fs-4"></i>
                        <div>
                            <h6 class="mb-1">Mission</h6>
                            <p class="text-muted mb-0">To cultivate early learning through creativity, routines, and positive relationships.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 fade-up">
                <div class="info-card">
                    <h5 class="mb-3">Facilities</h5>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2"><i class="bi bi-check-circle text-success"></i> Bright classrooms with learning zones</li>
                        <li class="mb-2"><i class="bi bi-check-circle text-success"></i> Safe outdoor play area</li>
                        <li class="mb-2"><i class="bi bi-check-circle text-success"></i> Art, music, and reading corners</li>
                        <li><i class="bi bi-check-circle text-success"></i> Hygienic nap and snack space</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
