@extends('layouts.app')

@section('title', 'Events')

@section('content')
<section class="section-space">
    <div class="container">
        <div class="text-center mb-5 fade-up">
            <h2 class="section-title">Upcoming Events</h2>
            <p class="text-muted">Celebrate learning milestones and joyful moments.</p>
        </div>
        <div class="row g-4">
            @forelse ($events as $event)
                <div class="col-md-6 fade-up">
                    <div class="event-card hover-lift">
                        <div class="event-date">
                            <span class="month">{{ $event->event_date->format('M') }}</span>
                            <span class="day">{{ $event->event_date->format('d') }}</span>
                        </div>
                        <div>
                            <h5>{{ $event->title }}</h5>
                            <p class="text-muted mb-2">{{ $event->description }}</p>
                            @if ($event->location)
                                <span class="badge bg-light text-dark"><i class="bi bi-geo-alt"></i> {{ $event->location }}</span>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info">No events scheduled yet.</div>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
