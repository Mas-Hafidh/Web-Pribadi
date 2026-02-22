<?php
echo "<h1>Debug Info</h1>";
echo "<p>PHP Working: YES</p>";
echo "<p>BASE_PATH: " . realpath(__DIR__.'/../') . "</p>";
echo "<p>SCRIPT_NAME: " . $_SERVER['SCRIPT_NAME'] . "</p>";
echo "<p>REQUEST_URI: " . $_SERVER['REQUEST_URI'] . "</p>";

$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
echo "<p>BASE_URL: " . ($scriptDir !== '/' ? $scriptDir : '') . "</p>";

// Test CSS path
$cssPath = ($scriptDir !== '/' ? $scriptDir : '') . '/css/style.css';
echo "<p>CSS Path: " . $cssPath . "</p>";

// Check if CSS file exists
$cssFile = __DIR__ . '/css/style.css';
echo "<p>CSS File Exists: " . (file_exists($cssFile) ? 'YES' : 'NO') . "</p>";
echo "<p>CSS File Path: " . $cssFile . "</p>";

// Test database
try {
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=antzhvfn', 'root', '');
    echo "<p>Database: CONNECTED</p>";
    
    // Count writings
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM writings");
    $total = $stmt->fetch(PDO::FETCH_OBJ)->total;
    echo "<p>Total Writings: " . $total . "</p>";
} catch (PDOException $e) {
    echo "<p>Database: ERROR - " . $e->getMessage() . "</p>";
}
?>

<hr>
<h2>Test CSS Link</h2>
<link rel="stylesheet" href="<?php echo $cssPath; ?>">
<style>
    body { font-family: sans-serif; padding: 20px; }
    h1 { color: #2c3e50; }
    p { margin: 10px 0; }
</style>

<h2>Direct CSS Test:</h2>
<a href="<?php echo $cssPath; ?>" target="_blank">Click to open CSS file</a>

<hr>
<h2>Load Main Page:</h2>
<a href="<?php echo ($scriptDir !== '/' ? $scriptDir : ''); ?>/">Go to Homepage</a>
