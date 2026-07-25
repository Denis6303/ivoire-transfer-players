<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light">
<div class="container-fluid px-0">
    <div class="d-flex min-vh-100">
        <aside class="bg-dark text-white p-4 d-none d-lg-block" style="width: 260px;">
            <a href="{{ route('admin.dashboard') }}" class="d-block mb-4 h5 text-white text-decoration-none fw-bold">
                {{ config('app.name') }}
            </a>
            <nav class="nav flex-column gap-2">
                <a class="nav-link text-white p-0 {{ request()->routeIs('admin.dashboard') ? 'fw-bold' : '' }}" href="{{ route('admin.dashboard') }}">
                    Dashboard
                </a>
            </nav>
        </aside>

        <div class="flex-grow-1 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h4 mb-0">@yield('title', 'Admin')</h1>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-secondary btn-sm">Déconnexion</button>
                </form>
            </div>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @yield('content')
        </div>
    </div>
</div>
</body>
</html>
