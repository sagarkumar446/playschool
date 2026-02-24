@extends('layouts.admin')

@section('title', 'Edit Result')

@section('content')
<h4 class="mb-3">Edit Result</h4>

<form method="POST" action="{{ route('admin.results.update', $result) }}" class="card p-4">
    @csrf
    @method('PUT')
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Student</label>
            <select name="student_id" class="form-select" required>
                @foreach ($students as $student)
                    <option value="{{ $student->id }}" @selected(old('student_id', $result->student_id) == $student->id)>
                        {{ $student->name }} ({{ $student->student_id }})
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">Term</label>
            <input type="text" name="term" class="form-control" value="{{ old('term', $result->term) }}" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">Score</label>
            <input type="text" name="score" class="form-control" value="{{ old('score', $result->score) }}" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">Grade</label>
            <input type="text" name="grade" class="form-control" value="{{ old('grade', $result->grade) }}">
        </div>
        <div class="col-12">
            <label class="form-label">Remarks</label>
            <textarea name="remarks" class="form-control" rows="3">{{ old('remarks', $result->remarks) }}</textarea>
        </div>
    </div>
    <div class="mt-4 d-flex gap-2">
        <button class="btn btn-primary" type="submit">Update</button>
        <a href="{{ route('admin.results.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </div>
</form>
@endsection
