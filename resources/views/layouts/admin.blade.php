<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') | OBA Admin</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f7f9;
        }

        /* Sidebar */
        .sidebar {
            width: 230px;
            height: 100vh;
            position: fixed;
            background: #1a4d2e;
            color: white;
            padding-top: 20px;
        }

        .sidebar h4 {
            text-align: center;
            margin-bottom: 20px;
        }

        .sidebar a {
            display: block;
            color: #ddd;
            padding: 10px 20px;
            text-decoration: none;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #2b6e3c;
            color: white;
        }

        /* Content */
        .content {
            margin-left: 230px;
            padding: 20px;
        }

        /* Topbar */
        .topbar {
            background: white;
            padding: 10px 20px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }

        .card {
            border-radius: 10px;
        }
    </style>

    @stack('styles')
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <h4><i class="fas fa-leaf"></i> OBA Admin</h4>

    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <i class="fas fa-home"></i> Dashboard
    </a>

    <a href="{{ route('admin.employees.index') }}" class="{{ request()->routeIs('admin.employees.*') ? 'active' : '' }}">
        <i class="fas fa-users"></i> Employees
    </a>

    <a href="{{ route('admin.vacancies.index') }}" class="{{ request()->routeIs('admin.vacancies.*') ? 'active' : '' }}">
        <i class="fas fa-briefcase"></i> Vacancies
    </a>

    <a href="{{ route('admin.news.index') }}" class="{{ request()->routeIs('admin.news.*') ? 'active' : '' }}">
        <i class="fas fa-newspaper"></i> News
    </a>

    <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
        <i class="fas fa-user-shield"></i> Admin Users
    </a>

    <a href="{{ route('admin.logs.index') }}" class="{{ request()->routeIs('admin.logs.*') ? 'active' : '' }}">
        <i class="fas fa-history"></i> Logs
    </a>

    <hr>

    <a href="{{ url('admin.profile') }}">
        <i class="fas fa-user"></i> Profile
    </a>

    <form method="POST" action="{{ url('logout') }}">
        @csrf
        <button class="btn btn-danger w-100 mt-3">Logout</button>
    </form>
</div>

<!-- Main Content -->
<div class="content">

    <!-- Topbar -->
    <div class="topbar">
        <h5>@yield('title')</h5>

        <div>
            <span class="me-2">Admin</span>
            <i class="fas fa-user-circle"></i>
        </div>
    </div>

    <!-- Alerts -->
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <!-- Page Content -->
    @yield('content')

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')
</body>
</html>