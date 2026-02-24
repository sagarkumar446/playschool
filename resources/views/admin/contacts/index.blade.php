@extends('layouts.admin')

@section('title', 'Contact Messages')

@section('content')
<h4 class="mb-3">Contact Messages</h4>

<div class="table-responsive">
    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Subject</th>
                <th>Message</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($messages as $message)
                <tr>
                    <td>{{ $message->name }}</td>
                    <td>{{ $message->email }}</td>
                    <td>{{ $message->phone }}</td>
                    <td>{{ $message->subject ?? 'N/A' }}</td>
                    <td>{{ $message->message }}</td>
                    <td>{{ $message->created_at->format('d M Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">No messages yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
