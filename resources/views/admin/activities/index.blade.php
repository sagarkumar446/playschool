@extends('layouts.admin')

@section('title', 'Activities')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Activities</h4>
    <a href="{{ route('admin.activities.create') }}" class="btn btn-primary btn-sm">Add Activity</a>
</div>

<div class="table-responsive">
    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th>Title</th>
                <th>Status</th>
                <th>Icon</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($activities as $activity)
                <tr>
                    <td>{{ $activity->title }}</td>
                    <td>
                        <span class="badge {{ $activity->is_active ? 'bg-success' : 'bg-secondary' }}">
                            {{ $activity->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td><i class="bi {{ $activity->icon ?? 'bi-stars' }}"></i></td>
                    <td class="text-end">
                        <div class="d-flex gap-2 justify-content-end">
                            <a href="{{ route('admin.activities.edit', $activity) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form method="POST" action="{{ route('admin.activities.destroy', $activity) }}" onsubmit="return confirm('Delete this activity?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center text-muted">No activities found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
