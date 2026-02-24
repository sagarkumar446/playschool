@extends('layouts.admin')

@section('title', 'Add Activity')

@section('content')
<h4 class="mb-3">Add Activity</h4>

<form method="POST" action="{{ route('admin.activities.store') }}" class="card p-4">
    @csrf
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Icon (Bootstrap icon class)</label>
            <input type="text" name="icon" class="form-control" value="{{ old('icon', 'bi-stars') }}">
        </div>
        <div class="col-12">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3" required>{{ old('description') }}</textarea>
        </div>
        <div class="col-12">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="is_active" value="1" @checked(old('is_active', true))>
                <label class="form-check-label">Active</label>
            </div>
        </div>
    </div>
    <div class="mt-4 d-flex gap-2">
        <button class="btn btn-primary" type="submit">Save</button>
        <a href="{{ route('admin.activities.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </div>
</form>
@endsection
