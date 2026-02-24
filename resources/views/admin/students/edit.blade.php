@extends('layouts.admin')

@section('title', 'Edit Student')

@section('content')
<h4 class="mb-3">Edit Student</h4>

<form method="POST" action="{{ route('admin.students.update', $student) }}" class="card p-4">
    @csrf
    @method('PUT')
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Student ID</label>
            <input type="text" name="student_id" class="form-control" value="{{ old('student_id', $student->student_id) }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Student Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $student->name) }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Date of Birth</label>
            <input type="date" name="dob" class="form-control" value="{{ old('dob', $student->dob?->format('Y-m-d')) }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Gender</label>
            <select name="gender" class="form-select" required>
                <option value="Male" @selected(old('gender', $student->gender) === 'Male')>Male</option>
                <option value="Female" @selected(old('gender', $student->gender) === 'Female')>Female</option>
                <option value="Other" @selected(old('gender', $student->gender) === 'Other')>Other</option>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">Parent Name</label>
            <input type="text" name="parent_name" class="form-control" value="{{ old('parent_name', $student->parent_name) }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" class="form-control" value="{{ old('phone', $student->phone) }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $student->email) }}">
        </div>
        <div class="col-md-6">
            <label class="form-label">Class</label>
            <input type="text" name="class" class="form-control" value="{{ old('class', $student->class) }}" required>
        </div>
        <div class="col-12">
            <label class="form-label">Address</label>
            <textarea name="address" class="form-control" rows="3" required>{{ old('address', $student->address) }}</textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label">Joined At</label>
            <input type="date" name="joined_at" class="form-control" value="{{ old('joined_at', $student->joined_at?->format('Y-m-d')) }}">
        </div>
    </div>
    <div class="mt-4 d-flex gap-2">
        <button class="btn btn-primary" type="submit">Update Student</button>
        <a href="{{ route('admin.students.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </div>
</form>
@endsection
