@extends('layouts.admin')

@section('title', 'Fees')

@section('content')
<h4 class="mb-3">Fee Management</h4>

<div class="table-responsive">
    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th>Student</th>
                <th>Class</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Due Date</th>
                <th class="text-end">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($students as $student)
                <tr>
                    <td>
                        <div class="fw-semibold">{{ $student->name }}</div>
                        <small class="text-muted">{{ $student->student_id }}</small>
                    </td>
                    <td>{{ $student->class }}</td>
                    <td>{{ optional($student->fee)->amount ? number_format($student->fee->amount, 2) : '0.00' }}</td>
                    <td>
                        <span class="badge {{ optional($student->fee)->status === 'paid' ? 'bg-success' : 'bg-warning text-dark' }}">
                            {{ optional($student->fee)->status ?? 'Pending' }}
                        </span>
                    </td>
                    <td>{{ optional($student->fee)->due_date?->format('d M Y') ?? 'N/A' }}</td>
                    <td class="text-end">
                        <a href="{{ route('admin.fees.edit', $student) }}" class="btn btn-sm btn-outline-primary">Assign / Update</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">No students found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
