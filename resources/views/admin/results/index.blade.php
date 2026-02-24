@extends('layouts.admin')

@section('title', 'Results')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Results</h4>
    <a href="{{ route('admin.results.create') }}" class="btn btn-primary btn-sm">Add Result</a>
</div>

<div class="table-responsive">
    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th>Student</th>
                <th>Term</th>
                <th>Score</th>
                <th>Grade</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($results as $result)
                <tr>
                    <td>
                        <div class="fw-semibold">{{ $result->student?->name }}</div>
                        <small class="text-muted">{{ $result->student?->student_id }}</small>
                    </td>
                    <td>{{ $result->term }}</td>
                    <td>{{ $result->score }}</td>
                    <td>{{ $result->grade ?? 'N/A' }}</td>
                    <td class="text-end">
                        <div class="d-flex gap-2 justify-content-end">
                            <a href="{{ route('admin.results.edit', $result) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form method="POST" action="{{ route('admin.results.destroy', $result) }}" onsubmit="return confirm('Delete this result?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">No results found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
