@extends('layouts.app')

@section('title', 'Results')

@section('content')
<section class="section-space">
    <div class="container">
        <div class="text-center mb-4 fade-up">
            <h2 class="section-title">Check Student Results</h2>
            <p class="text-muted">Search by student ID or name to view results.</p>
        </div>

        <div class="result-search-card fade-up">
            <form method="GET" action="{{ route('results') }}" class="row g-3 align-items-center">
                <div class="col-md-9">
                    <input type="text" name="q" value="{{ $query }}" class="form-control" placeholder="Enter student ID or name">
                </div>
                <div class="col-md-3 d-grid">
                    <button class="btn btn-primary" type="submit">Search</button>
                </div>
            </form>
        </div>

        @if ($query !== '')
            <div class="mt-4 fade-up">
                @if ($students->isEmpty())
                    <div class="alert alert-warning">No results found for "{{ $query }}".</div>
                @else
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Student ID</th>
                                    <th>Name</th>
                                    <th>Term</th>
                                    <th>Score</th>
                                    <th>Grade</th>
                                    <th>Fee Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($students as $student)
                                    <tr>
                                        <td>{{ $student->student_id }}</td>
                                        <td>{{ $student->name }}</td>
                                        <td>{{ optional($student->result)->term ?? 'N/A' }}</td>
                                        <td>{{ optional($student->result)->score ?? 'N/A' }}</td>
                                        <td>{{ optional($student->result)->grade ?? 'N/A' }}</td>
                                        <td>
                                            <span class="badge {{ optional($student->fee)->status === 'paid' ? 'bg-success' : 'bg-warning text-dark' }}">
                                                {{ optional($student->fee)->status ?? 'Pending' }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        @endif
    </div>
</section>
@endsection
