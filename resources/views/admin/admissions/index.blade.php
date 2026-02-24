@extends('layouts.admin')

@section('title', 'Admissions')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Admissions</h4>
</div>

<div class="table-responsive">
    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th>Student</th>
                <th>Parent</th>
                <th>Class</th>
                <th>Phone</th>
                <th>Status</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($admissions as $admission)
                <tr>
                    <td>
                        <div class="fw-semibold">{{ $admission->student_name }}</div>
                        <small class="text-muted">DOB: {{ $admission->dob->format('d M Y') }}</small>
                    </td>
                    <td>{{ $admission->parent_name }}</td>
                    <td>{{ $admission->class }}</td>
                    <td>{{ $admission->phone }}</td>
                    <td>
                        <span class="badge {{ $admission->status === 'approved' ? 'bg-success' : ($admission->status === 'rejected' ? 'bg-danger' : 'bg-warning text-dark') }}">
                            {{ ucfirst($admission->status) }}
                        </span>
                    </td>
                    <td class="text-end">
                        <div class="d-flex gap-2 justify-content-end">
                            <form method="POST" action="{{ route('admin.admissions.approve', $admission) }}">
                                @csrf
                                <button class="btn btn-sm btn-success" type="submit" @disabled($admission->status === 'approved')>Approve</button>
                            </form>
                            <form method="POST" action="{{ route('admin.admissions.reject', $admission) }}">
                                @csrf
                                <button class="btn btn-sm btn-outline-danger" type="submit" @disabled($admission->status === 'rejected')>Reject</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">No admissions found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
