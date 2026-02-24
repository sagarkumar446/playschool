@extends('layouts.admin')

@section('title', 'Add Student')

@section('content')
<h4 class="mb-3">Add Student</h4>

<form method="POST" action="{{ route('admin.students.store') }}" class="card p-4">
    @csrf
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Student ID (optional)</label>
            <input type="text" name="student_id" class="form-control" value="{{ old('student_id') }}">
        </div>
        <div class="col-md-6">
            <label class="form-label">Student Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Date of Birth</label>
            <input type="date" name="dob" class="form-control" value="{{ old('dob') }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Gender</label>
            <select name="gender" class="form-select" required>
                <option value="">Select</option>
                <option value="Male" @selected(old('gender') === 'Male')>Male</option>
                <option value="Female" @selected(old('gender') === 'Female')>Female</option>
                <option value="Other" @selected(old('gender') === 'Other')>Other</option>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">Parent Name</label>
            <input type="text" name="parent_name" class="form-control" value="{{ old('parent_name') }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}">
        </div>
        <div class="col-md-6">
            <label class="form-label">Class</label>
            <input type="text" name="class" class="form-control" value="{{ old('class') }}" required>
        </div>
        <div class="col-12">
            <label class="form-label">Address</label>
            <textarea name="address" class="form-control" rows="3" required>{{ old('address') }}</textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label">Joined At</label>
            <input type="date" name="joined_at" class="form-control" value="{{ old('joined_at') }}">
        </div>
    </div>
    <div class="mt-4 d-flex gap-2">
        <button class="btn btn-primary" type="submit">Save Student</button>
        <a href="{{ route('admin.students.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </div>
</form>
@endsection
