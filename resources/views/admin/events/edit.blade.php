@extends('layouts.admin')

@section('title', 'Edit Event')

@section('content')
<h4 class="mb-3">Edit Event</h4>

<form method="POST" action="{{ route('admin.events.update', $event) }}" class="card p-4">
    @csrf
    @method('PUT')
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $event->title) }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Event Date</label>
            <input type="date" name="event_date" class="form-control" value="{{ old('event_date', $event->event_date->format('Y-m-d')) }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Location</label>
            <input type="text" name="location" class="form-control" value="{{ old('location', $event->location) }}">
        </div>
        <div class="col-12">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3" required>{{ old('description', $event->description) }}</textarea>
        </div>
    </div>
    <div class="mt-4 d-flex gap-2">
        <button class="btn btn-primary" type="submit">Update</button>
        <a href="{{ route('admin.events.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </div>
</form>
@endsection
