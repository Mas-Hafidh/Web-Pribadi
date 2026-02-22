<!DOCTYPE html>
<html>
<head>
    <title>Antzhvfn Diagnostic</title>
    <style>
        body { font-family: monospace; padding: 20px; background: #f5f5f5; }
        .section { background: white; padding: 20px; margin: 20px 0; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        h1 { color: #2c3e50; }
        h2 { color: #3498db; border-bottom: 2px solid #3498db; padding-bottom: 10px; }
        .ok { color: green; font-weight: bold; }
        .error { color: red; font-weight: bold; }
        .info { color: #666; }
        pre { background: #f8f9fa; padding: 10px; border-radius: 4px; overflow-x: auto; }
        .test-box { border: 2px solid #ddd; padding: 15px; margin: 10px 0; }
    </style>
</head>
<body>
    <h1>🔍 Antzhvfn Diagnostic Tool</h1>

<?php
// 1. PHP Info
echo '<div class="section">';
echo '<h2>1. PHP Environment</h2>';
echo '<p>PHP Version: <span class="ok">' . PHP_VERSION . '</span></p>';
echo '<p>Server Software: ' . $_SERVER['SERVER_SOFTWARE'] . '</p>';
echo '<p>Document Root: ' . $_SERVER['DOCUMENT_ROOT'] . '</p>';
echo '<p>Script Filename: ' . $_SERVER['SCRIPT_FILENAME'] . '</p>';
echo '</div>';

// 2. Path Info
echo '<div class="section">';
echo '<h2>2. Path Detection</h2>';
$baseDir = realpath(__DIR__.'/../');
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
$baseUrl = $scriptDir !== '/' ? $scriptDir : '';

echo '<p>BASE_PATH: <code>' . $baseDir . '</code></p>';
echo '<p>SCRIPT_NAME: <code>' . $_SERVER['SCRIPT_NAME'] . '</code></p>';
echo '<p>Script Directory: <code>' . $scriptDir . '</code></p>';
echo '<p>BASE_URL: <code>' . $baseUrl . '</code></p>';
echo '<p>CSS Path: <code>' . $baseUrl . '/css/style.css</code></p>';
echo '</div>';

// 3. File System Check
echo '<div class="section">';
echo '<h2>3. File System Check</h2>';

$files = [
    'CSS' => __DIR__ . '/css/style.css',
    'JS Focus' => __DIR__ . '/js/focus-mode.js',
    'JS Gallery' => __DIR__ . '/js/gallery.js',
    'View Layout' => $baseDir . '/resources/views/layouts/main.blade.php',
    'View About' => $baseDir . '/resources/views/pages/about.blade.php',
    'Routes' => $baseDir . '/routes/web.php',
    'Router' => $baseDir . '/app/Router.php',
];

foreach ($files as $name => $path) {
    $exists = file_exists($path);
    $status = $exists ? '<span class="ok">✓ EXISTS</span>' : '<span class="error">✗ MISSING</span>';
    echo "<p>$name: $status<br><small class='info'>$path</small></p>";
}
echo '</div>';

// 4. Database Check
echo '<div class="section">';
echo '<h2>4. Database Connection</h2>';
try {
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=antzhvfn', 'root', '');
    echo '<p class="ok">✓ Database Connected</p>';
    
    // Check tables
    $tables = ['writings', 'gallery'];
    foreach ($tables as $table) {
        try {
            $stmt = $pdo->query("SELECT COUNT(*) as total FROM $table");
            $count = $stmt->fetch(PDO::FETCH_OBJ)->total;
            echo "<p>Table '$table': <span class='ok'>$count rows</span></p>";
        } catch (Exception $e) {
            echo "<p>Table '$table': <span class='error'>ERROR - " . $e->getMessage() . "</span></p>";
        }
    }
    
    // Show sample writing
    $stmt = $pdo->query("SELECT * FROM writings WHERE is_draft = 0 AND is_private = 0 LIMIT 1");
    $writing = $stmt->fetch(PDO::FETCH_OBJ);
    if ($writing) {
        echo '<div class="test-box">';
        echo '<strong>Sample Writing:</strong><br>';
        echo 'Title: ' . htmlspecialchars($writing->title) . '<br>';
        echo 'Content: ' . htmlspecialchars(substr($writing->content, 0, 100)) . '...<br>';
        echo '</div>';
    }
    
} catch (PDOException $e) {
    echo '<p class="error">✗ Database Connection Failed: ' . $e->getMessage() . '</p>';
}
echo '</div>';

// 5. Template Test
echo '<div class="section">';
echo '<h2>5. Template Engine Test</h2>';

$viewPath = $baseDir . '/resources/views/pages/about.blade.php';
if (file_exists($viewPath)) {
    $content = file_get_contents($viewPath);
    echo '<p class="ok">✓ About template loaded (' . strlen($content) . ' bytes)</p>';
    
    // Show first 500 chars
    echo '<pre>' . htmlspecialchars(substr($content, 0, 500)) . '...</pre>';
} else {
    echo '<p class="error">✗ About template not found</p>';
}
echo '</div>';

// 6. CSS Test
echo '<div class="section">';
echo '<h2>6. CSS Loading Test</h2>';
$cssPath = __DIR__ . '/css/style.css';
if (file_exists($cssPath)) {
    $cssSize = filesize($cssPath);
    echo '<p class="ok">✓ CSS file exists (' . number_format($cssSize) . ' bytes)</p>';
    
    // Show first 500 chars
    $cssContent = file_get_contents($cssPath);
    echo '<pre>' . htmlspecialchars(substr($cssContent, 0, 500)) . '...</pre>';
    
    // Test if CSS is accessible via HTTP
    echo '<p><a href="' . $baseUrl . '/css/style.css" target="_blank">Click to test CSS access</a></p>';
} else {
    echo '<p class="error">✗ CSS file not found at: ' . $cssPath . '</p>';
}
echo '</div>';

// 7. Router Test
echo '<div class="section">';
echo '<h2>7. Router & Routes Test</h2>';
if (file_exists($baseDir . '/app/Router.php')) {
    echo '<p class="ok">✓ Router class exists</p>';
    
    // Include router and routes
    require_once $baseDir . '/app/Router.php';
    
    // Mock controllers for testing
    if (!class_exists('PageController')) {
        eval('
        class PageController {
            public function about() { return "About called"; }
        }
        ');
    }
    
    // Load routes
    require $baseDir . '/routes/web.php';
    
    $routes = Route::getRoutes();
    echo '<p>Total routes: ' . count($routes) . '</p>';
    
    echo '<table border="1" cellpadding="5" style="width:100%; border-collapse: collapse;">';
    echo '<tr><th>Method</th><th>URI</th><th>Name</th></tr>';
    foreach (array_slice($routes, 0, 10) as $route) {
        echo '<tr>';
        echo '<td>' . $route['method'] . '</td>';
        echo '<td>' . $route['uri'] . '</td>';
        echo '<td>' . ($route['name'] ?? '-') . '</td>';
        echo '</tr>';
    }
    echo '</table>';
} else {
    echo '<p class="error">✗ Router not found</p>';
}
echo '</div>';

// 8. Direct Template Render Test
echo '<div class="section">';
echo '<h2>8. Direct Template Render Test</h2>';
echo '<div class="test-box">';
echo '<h3>Rendering About Page:</h3>';

// Simple template render
$viewPath = $baseDir . '/resources/views/pages/about.blade.php';
$layoutPath = $baseDir . '/resources/views/layouts/main.blade.php';

if (file_exists($viewPath) && file_exists($layoutPath)) {
    $content = file_get_contents($viewPath);
    $layout = file_get_contents($layoutPath);
    
    // Extract sections
    preg_match_all("/@section\('(.+?)'\)(.*?)@endsection/s", $content, $sections, PREG_SET_ORDER);
    
    // Replace yields
    foreach ($sections as $section) {
        $sectionName = $section[1];
        $sectionContent = $section[2];
        $layout = str_replace("@yield('$sectionName')", $sectionContent, $layout);
    }
    
    // Remove remaining yields
    $layout = preg_replace("/@yield\('(.+?)'\)/", '', $layout);
    
    // Process basic directives
    $layout = preg_replace('/@if\s*\((.+?)\)/', '<?php if ($1): ?>', $layout);
    $layout = preg_replace('/@endif/', '<?php endif; ?>', $layout);
    
    // Show processed template
    echo '<pre style="max-height: 300px; overflow-y: auto;">' . htmlspecialchars($layout) . '</pre>';
} else {
    echo '<p class="error">Templates not found</p>';
}

echo '</div>';
echo '</div>';

// 9. Action Links
echo '<div class="section">';
echo '<h2>9. Test Links</h2>';
echo '<p><a href="' . $baseUrl . '/" target="_blank"><strong>→ Go to Homepage</strong></a></p>';
echo '<p><a href="' . $baseUrl . '/writings">→ Go to Writings</a></p>';
echo '<p><a href="' . $baseUrl . '/admin/login">→ Go to Admin Login</a></p>';
echo '</div>';
?>

</body>
</html>
