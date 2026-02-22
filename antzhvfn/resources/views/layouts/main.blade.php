<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Antzhvfn')</title>
    <link rel="stylesheet" href="<?php echo asset('css/style.css'); ?>">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand">
                <div class="logo-placeholder"></div>
                <span class="site-name">Antzhvfn</span>
            </div>
            <ul class="nav-menu">
                <li><a href="<?php echo url('/'); ?>" class="{{ request()->is('/') ? 'active' : '' }}">About</a></li>
                <li><a href="<?php echo url('/writings'); ?>" class="{{ request()->is('writings*') ? 'active' : '' }}">Writings</a></li>
                <li><a href="<?php echo url('/gallery'); ?>" class="{{ request()->is('gallery') ? 'active' : '' }}">Gallery</a></li>
                <li><a href="<?php echo url('/playground'); ?>" class="{{ request()->is('playground') ? 'active' : '' }}">Playground</a></li>
                <li><a href="<?php echo url('/contact'); ?>" class="{{ request()->is('contact') ? 'active' : '' }}">Contact</a></li>
            </ul>
        </div>
    </nav>

    <main class="main-content">
        @yield('content')
    </main>

    <footer class="footer">
        <div class="container">
            <p>&copy; 2026 Antzhvfn. All rights reserved.</p>
        </div>
    </footer>

    @yield('scripts')
</body>
</html>
