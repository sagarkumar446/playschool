@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="row g-4">
    <div class="col-md-4">
        <div class="stat-card">
            <h6>Total Students</h6>
            <p class="display-6 mb-0">{{ $totalStudents }}</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <h6>Pending Admissions</h6>
            <p class="display-6 mb-0">{{ $pendingAdmissions }}</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <h6>Fees Due</h6>
            <p class="display-6 mb-0">{{ $feesDue }}</p>
        </div>
    </div>
</div>
@endsection
