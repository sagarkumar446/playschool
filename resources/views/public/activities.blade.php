@extends('layouts.app')

@section('title', 'Activities')

@section('content')
<section class="section-space">
    <div class="container">
        <div class="text-center mb-5 fade-up">
            <h2 class="section-title">Learning Activities</h2>
            <p class="text-muted">Engaging activities that blend play with early learning.</p>
        </div>
        <div class="row g-4">
            @forelse ($activities as $activity)
                <div class="col-md-4 fade-up">
                    <div class="activity-card hover-lift">
                        <div class="activity-icon">
                            <i class="bi {{ $activity->icon ?? 'bi-stars' }}"></i>
                        </div>
                        <h5>{{ $activity->title }}</h5>
                        <p class="text-muted">{{ $activity->description }}</p>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info">No activities available yet.</div>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
