<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $siteName ?? 'BrightSteps Playschool' }} Admin - @yield('title', 'Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body class="admin-body">
    <nav class="navbar navbar-expand-lg navbar-light admin-navbar px-3">
        <a class="navbar-brand fw-semibold" href="{{ route('admin.dashboard') }}">{{ $siteName ?? 'BrightSteps Playschool' }} Admin</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav" aria-controls="adminNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="adminNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('admin.admissions.index') }}">Admissions</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('admin.students.index') }}">Students</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('admin.fees.index') }}">Fees</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('admin.results.index') }}">Results</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('admin.activities.index') }}">Activities</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('admin.events.index') }}">Events</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('admin.contacts.index') }}">Contacts</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('admin.settings.edit') }}">Settings</a></li>
                <li class="nav-item">
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button class="btn btn-outline-light btn-sm ms-lg-2" type="submit">Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    </nav>

    <main class="container py-4">
        @include('partials.flash')
        @yield('content')
    </main>

    <footer class="admin-footer py-3 mt-5">
        <div class="container d-flex flex-wrap justify-content-between align-items-center">
            <span class="small text-muted">{{ $siteName ?? 'BrightSteps Playschool' }} Admin Panel</span>
            <span class="small text-muted">Secure access for staff only</span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
