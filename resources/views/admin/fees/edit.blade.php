@extends('layouts.admin')

@section('title', 'Update Fees')

@section('content')
<h4 class="mb-3">Assign Fee</h4>

<div class="card p-4">
    <h6 class="mb-3">{{ $student->name }} ({{ $student->student_id }})</h6>
    <form method="POST" action="{{ route('admin.fees.update', $student) }}">
        @csrf
        @method('PUT')
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Amount</label>
                <input type="number" step="0.01" name="amount" class="form-control" value="{{ old('amount', $fee->amount ?? 0) }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Status</label>
                <select name="status" class="form-select" required>
                    <option value="pending" @selected(old('status', $fee->status ?? 'pending') === 'pending')>Pending</option>
                    <option value="paid" @selected(old('status', $fee->status ?? '') === 'paid')>Paid</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Due Date</label>
                <input type="date" name="due_date" class="form-control" value="{{ old('due_date', $fee?->due_date?->format('Y-m-d')) }}">
            </div>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button class="btn btn-primary" type="submit">Save</button>
            <a href="{{ route('admin.fees.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
