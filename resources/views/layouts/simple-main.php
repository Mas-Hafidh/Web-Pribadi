<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <link rel="stylesheet" href="<?php echo asset('css/style.css'); ?>">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand">
                <div class="logo-placeholder">A</div>
                <span class="site-name">Antzhvfn</span>
            </div>
            <ul class="nav-menu">
                <li><a href="<?php echo url(); ?>" class="<?php echo $page === 'about' ? 'active' : ''; ?>">About</a></li>
                <li><a href="<?php echo url('writings'); ?>" class="<?php echo $page === 'writings' ? 'active' : ''; ?>">Writings</a></li>
                <li><a href="<?php echo url('gallery'); ?>" class="<?php echo $page === 'gallery' ? 'active' : ''; ?>">Gallery</a></li>
                <li><a href="<?php echo url('playground'); ?>" class="<?php echo $page === 'playground' ? 'active' : ''; ?>">Playground</a></li>
                <li><a href="<?php echo url('contact'); ?>" class="<?php echo $page === 'contact' ? 'active' : ''; ?>">Contact</a></li>
            </ul>
        </div>
    </nav>

    <main class="main-content">
        <!-- Decorative Elements -->
        <div class="decorative-circle decorative-circle-1"></div>
        <div class="decorative-circle decorative-circle-2"></div>
        
        <?php
        // Include page content
        $pagePath = BASE_PATH . '/resources/views/pages/' . $page . '.php';
        if (file_exists($pagePath)) {
            include $pagePath;
        } else {
            echo '<div class="container"><p>Page template not found: ' . htmlspecialchars($page) . '</p></div>';
        }
        ?>
    </main>

    <footer class="footer">
        <div class="container">
            <p>&copy; 2026 Antzhvfn. All rights reserved.</p>
        </div>
    </footer>

    <?php
    // Include page-specific scripts
    if ($page === 'writing-detail') {
        echo '<script src="' . asset('js/focus-mode.js') . '"></script>';
    } elseif ($page === 'gallery') {
        echo '<script src="' . asset('js/gallery.js') . '"></script>';
    }
    ?>
</body>
</html>
