@extends('layouts.app')

@section('title', 'Admission')

@section('content')
<section class="section-space">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="text-center mb-4 fade-up">
                    <h2 class="section-title">Online Admission Form</h2>
                    <p class="text-muted">Share your child's details to begin the admission process.</p>
                </div>

                <div class="form-card fade-up">
                    <form method="POST" action="{{ route('admission.submit') }}">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Student Name</label>
                                <input type="text" name="student_name" class="form-control" value="{{ old('student_name') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Date of Birth</label>
                                <input type="date" name="dob" class="form-control" value="{{ old('dob') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Gender</label>
                                <select name="gender" class="form-select" required>
                                    <option value="">Choose</option>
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
                            <div class="col-12">
                                <label class="form-label">Address</label>
                                <textarea name="address" class="form-control" rows="3" required>{{ old('address') }}</textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Class</label>
                                <select name="class" class="form-select" required>
                                    <option value="">Select</option>
                                    <option value="Playgroup" @selected(old('class') === 'Playgroup')>Playgroup</option>
                                    <option value="Nursery" @selected(old('class') === 'Nursery')>Nursery</option>
                                    <option value="Junior KG" @selected(old('class') === 'Junior KG')>Junior KG</option>
                                    <option value="Senior KG" @selected(old('class') === 'Senior KG')>Senior KG</option>
                                </select>
                            </div>
                        </div>
                        <div class="mt-4 text-end">
                            <button class="btn btn-primary rounded-pill" type="submit">Submit Admission</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
