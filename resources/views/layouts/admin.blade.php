<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - Antzhvfn')</title>
    <link rel="stylesheet" href="<?php echo asset('css/admin.css'); ?>">
</head>
<body class="admin-body">
    @if(Session::has('admin_logged_in'))
    <nav class="admin-nav">
        <div class="admin-nav-container">
            <div class="admin-brand">Admin Panel - Antzhvfn</div>
            <ul class="admin-menu">
                <li><a href="{{ route('admin.dashboard') }}" class="{{ request()->is('admin') ? 'active' : '' }}">Dashboard</a></li>
                <li><a href="{{ route('admin.writings') }}" class="{{ request()->is('admin/writings*') ? 'active' : '' }}">Writings</a></li>
                <li><a href="{{ route('admin.gallery') }}" class="{{ request()->is('admin/gallery') ? 'active' : '' }}">Gallery</a></li>
                <li>
                    <form action="{{ route('admin.logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn-logout">Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    </nav>
    @endif

    <main class="admin-main">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        
        @if(session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif
        
        @yield('content')
    </main>

    @yield('scripts')
</body>
</html>
