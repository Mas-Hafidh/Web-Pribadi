<?php
/**
 * Antzhvfn - Complete Admin System
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Load .env
if (file_exists(__DIR__.'/../.env')) {
    $lines = file(__DIR__.'/../.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0 || strpos($line, '=') === false) continue;
        list($name, $value) = explode('=', $line, 2);
        $_ENV[trim($name)] = trim($value);
    }
}

define('BASE_PATH', realpath(__DIR__.'/../'));
define('BASE_URL', dirname($_SERVER['SCRIPT_NAME']));

session_start();
if (!isset($_SESSION['_token'])) $_SESSION['_token'] = bin2hex(random_bytes(32));

// Simple autoloader
spl_autoload_register(function ($class) {
    $class = str_replace(['App\\', '\\'], ['', '/'], $class);
    $file = BASE_PATH . '/app/' . $class . '.php';
    if (file_exists($file)) require $file;
});

// Database
function db() {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO("mysql:host=127.0.0.1;port=3306;dbname=antzhvfn;charset=utf8mb4", 'root', '',
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ]
            );
        } catch (PDOException $e) {
            die("DB Error: " . $e->getMessage());
        }
    }
    return $pdo;
}

// Helpers
function asset($path) { return BASE_URL . '/' . ltrim($path, '/'); }
function url($path = '') { return BASE_URL . ($path ? '/' . ltrim($path, '/') : ''); }

// Get current page
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = str_replace(BASE_URL, '', $uri);
$uri = '/' . trim($uri, '/');

$method = $_SERVER['REQUEST_METHOD'];
$page = 'about';

// ===== POST HANDLERS =====

// Handle Admin Login POST
if ($uri === '/admin/login' && $method === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if ($username === 'admin' && $password === 'antzhvfn2024') {
        $_SESSION['admin_logged_in'] = true;
        header('Location: ' . url('admin'));
        exit;
    } else {
        $_SESSION['error'] = 'Username atau password salah';
        header('Location: ' . url('admin/login'));
        exit;
    }
}

// Handle Admin Logout
if ($uri === '/admin/logout' && $method === 'POST') {
    unset($_SESSION['admin_logged_in']);
    header('Location: ' . url('admin/login'));
    exit;
}

// Handle Admin Writing Create
if ($uri === '/admin/writings/store' && $method === 'POST') {
    if (!isset($_SESSION['admin_logged_in'])) {
        header('Location: ' . url('admin/login'));
        exit;
    }
    
    $title = $_POST['title'] ?? '';
    $summary = $_POST['summary'] ?? '';
    $content = $_POST['content'] ?? '';
    $is_draft = isset($_POST['is_draft']) ? 1 : 0;
    $is_private = isset($_POST['is_private']) ? 1 : 0;
    
    // Handle featured image upload
    $featured_image = null;
    if (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] === UPLOAD_ERR_OK) {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $fileType = $_FILES['featured_image']['type'];
        if (in_array($fileType, $allowedTypes) && $_FILES['featured_image']['size'] <= 5242880) {
            $filename = time() . '_' . $_FILES['featured_image']['name'];
            $destination = BASE_PATH . '/public/uploads/writings';
            if (!is_dir($destination)) {
                mkdir($destination, 0755, true);
            }
            if (move_uploaded_file($_FILES['featured_image']['tmp_name'], $destination . '/' . $filename)) {
                $featured_image = $filename;
            }
        }
    }
    
    if ($title && $content) {
        $stmt = db()->prepare("INSERT INTO writings (title, summary, content, featured_image, is_draft, is_private, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())");
        $stmt->execute([$title, $summary, $content, $featured_image, $is_draft, $is_private]);
        
        $_SESSION['success'] = 'Tulisan berhasil dibuat';
        header('Location: ' . url('admin/writings'));
    } else {
        $_SESSION['error'] = 'Title dan content wajib diisi';
        header('Location: ' . url('admin/writings/create'));
    }
    exit;
}

// Handle Admin Writing Update
if (preg_match('#^/admin/writings/(\d+)/update$#', $uri, $m) && $method === 'POST') {
    if (!isset($_SESSION['admin_logged_in'])) {
        header('Location: ' . url('admin/login'));
        exit;
    }
    
    $id = $m[1];
    $title = $_POST['title'] ?? '';
    $summary = $_POST['summary'] ?? '';
    $content = $_POST['content'] ?? '';
    $is_draft = isset($_POST['is_draft']) ? 1 : 0;
    $is_private = isset($_POST['is_private']) ? 1 : 0;
    
    // Get existing writing to preserve/replace featured_image
    $existing = db()->prepare("SELECT * FROM writings WHERE id = ?");
    $existing->execute([$id]);
    $existing = $existing->fetch();
    $featured_image = $existing ? $existing->featured_image : null;
    
    // Handle new featured image upload
    if (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] === UPLOAD_ERR_OK) {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $fileType = $_FILES['featured_image']['type'];
        if (in_array($fileType, $allowedTypes) && $_FILES['featured_image']['size'] <= 5242880) {
            $filename = time() . '_' . $_FILES['featured_image']['name'];
            $destination = BASE_PATH . '/public/uploads/writings';
            if (!is_dir($destination)) {
                mkdir($destination, 0755, true);
            }
            if (move_uploaded_file($_FILES['featured_image']['tmp_name'], $destination . '/' . $filename)) {
                // Delete old image if exists
                if ($featured_image && file_exists($destination . '/' . $featured_image)) {
                    unlink($destination . '/' . $featured_image);
                }
                $featured_image = $filename;
            }
        }
    }
    
    if ($title && $content) {
        $stmt = db()->prepare("UPDATE writings SET title = ?, summary = ?, content = ?, featured_image = ?, is_draft = ?, is_private = ?, updated_at = NOW() WHERE id = ?");
        $stmt->execute([$title, $summary, $content, $featured_image, $is_draft, $is_private, $id]);
        
        $_SESSION['success'] = 'Tulisan berhasil diperbarui';
        header('Location: ' . url('admin/writings'));
    } else {
        $_SESSION['error'] = 'Title dan content wajib diisi';
        header('Location: ' . url('admin/writings/' . $id . '/edit'));
    }
    exit;
}

// Handle Admin Writing Delete
if (preg_match('#^/admin/writings/(\d+)/delete$#', $uri, $m) && $method === 'POST') {
    if (!isset($_SESSION['admin_logged_in'])) {
        header('Location: ' . url('admin/login'));
        exit;
    }
    
    $id = $m[1];
    $stmt = db()->prepare("DELETE FROM writings WHERE id = ?");
    $stmt->execute([$id]);
    
    $_SESSION['success'] = 'Tulisan berhasil dihapus';
    header('Location: ' . url('admin/writings'));
    exit;
}

// Handle Admin About Update
if ($uri === '/admin/about/update' && $method === 'POST') {
    if (!isset($_SESSION['admin_logged_in'])) {
        header('Location: ' . url('admin/login'));
        exit;
    }
    
    $content = $_POST['about_content'] ?? '';
    
    // Simpan ke file
    $aboutFile = BASE_PATH . '/resources/views/pages/about.php';
    file_put_contents($aboutFile, $content);
    
    $_SESSION['success'] = 'Halaman About berhasil diperbarui';
    header('Location: ' . url('admin/about'));
    exit;
}

// Handle Admin Gallery Upload
if ($uri === '/admin/gallery/upload' && $method === 'POST') {
    if (!isset($_SESSION['admin_logged_in'])) {
        header('Location: ' . url('admin/login'));
        exit;
    }
    
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $fileType = $_FILES['photo']['type'];
        
        if (in_array($fileType, $allowedTypes) && $_FILES['photo']['size'] <= 5242880) {
            $filename = time() . '_' . $_FILES['photo']['name'];
            $destination = BASE_PATH . '/public/uploads/gallery';
            
            if (!is_dir($destination)) {
                mkdir($destination, 0755, true);
            }
            
            if (move_uploaded_file($_FILES['photo']['tmp_name'], $destination . '/' . $filename)) {
                $stmt = db()->prepare("INSERT INTO gallery (filename, album_name, title, description, created_at) VALUES (?, ?, ?, ?, NOW())");
                $stmt->execute([$filename, $_POST['album_name'] ?? null, $_POST['title'] ?? null, $_POST['description'] ?? null]);
                
                $_SESSION['success'] = 'Foto berhasil diupload';
            } else {
                $_SESSION['error'] = 'Gagal upload foto';
            }
        } else {
            $_SESSION['error'] = 'File tidak valid atau terlalu besar';
        }
    } else {
        $_SESSION['error'] = 'Pilih foto untuk diupload';
    }
    
    header('Location: ' . url('admin/gallery'));
    exit;
}

// Handle Admin Gallery Delete
if (preg_match('#^/admin/gallery/(\d+)/delete$#', $uri, $m) && $method === 'POST') {
    if (!isset($_SESSION['admin_logged_in'])) {
        header('Location: ' . url('admin/login'));
        exit;
    }
    
    $id = $m[1];
    $photo = db()->prepare("SELECT * FROM gallery WHERE id = ?");
    $photo->execute([$id]);
    $photo = $photo->fetch();
    
    if ($photo) {
        $filepath = BASE_PATH . '/public/uploads/gallery/' . $photo->filename;
        if (file_exists($filepath)) {
            unlink($filepath);
        }
        
        $stmt = db()->prepare("DELETE FROM gallery WHERE id = ?");
        $stmt->execute([$id]);
        
        $_SESSION['success'] = 'Foto berhasil dihapus';
    }
    
    header('Location: ' . url('admin/gallery'));
    exit;
}

// ===== GET ROUTING =====

if ($uri === '/' || $uri === '') {
    $page = 'about';
} elseif (preg_match('#^/writings/(\d+)$#', $uri, $m)) {
    $page = 'writing-detail';
    $writingId = $m[1];
} elseif ($uri === '/writings') {
    $page = 'writings';
} elseif ($uri === '/gallery') {
    $page = 'gallery';
} elseif ($uri === '/playground') {
    $page = 'playground';
} elseif ($uri === '/contact') {
    $page = 'contact';
} elseif ($uri === '/admin/login') {
    $page = 'admin-login';
} elseif (strpos($uri, '/admin') === 0) {
    // Admin pages - require auth
    if (!isset($_SESSION['admin_logged_in'])) {
        header('Location: ' . url('admin/login'));
        exit;
    }
    
    if ($uri === '/admin' || $uri === '/admin/') {
        $page = 'admin-dashboard';
    } elseif ($uri === '/admin/writings') {
        $page = 'admin-writings';
    } elseif ($uri === '/admin/writings/create') {
        $page = 'admin-writing-form';
    } elseif (preg_match('#^/admin/writings/(\d+)/edit$#', $uri, $m)) {
        $page = 'admin-writing-form';
        $editingId = $m[1];
        $writing = db()->prepare("SELECT * FROM writings WHERE id = ?");
        $writing->execute([$editingId]);
        $writing = $writing->fetch();
        if (!$writing) {
            $_SESSION['error'] = 'Tulisan tidak ditemukan';
            header('Location: ' . url('admin/writings'));
            exit;
        }
    } elseif ($uri === '/admin/gallery') {
        $page = 'admin-gallery';
    } elseif ($uri === '/admin/about') {
        $page = 'admin-about';
    } else {
        http_response_code(404);
        die('404 - Page Not Found');
    }
} else {
    http_response_code(404);
    die('404 - Page Not Found');
}

// Load page data
$pageTitle = 'Antzhvfn';

if ($page === 'about') {
    $pageTitle = 'About - Antzhvfn';
} elseif ($page === 'writings') {
    $pageTitle = 'Writings - Antzhvfn';
    $writings = db()->query("SELECT * FROM writings WHERE is_draft = 0 AND is_private = 0 ORDER BY created_at DESC")->fetchAll();
} elseif ($page === 'writing-detail' && isset($writingId)) {
    $writing = db()->prepare("SELECT * FROM writings WHERE id = ? AND is_draft = 0 AND is_private = 0");
    $writing->execute([$writingId]);
    $writing = $writing->fetch();
    if (!$writing) die('404 - Writing Not Found');
    $pageTitle = $writing->title . ' - Antzhvfn';
} elseif ($page === 'gallery') {
    $pageTitle = 'Gallery - Antzhvfn';
    // Get all albums
    $albums = db()->query("SELECT DISTINCT album_name FROM gallery WHERE album_name IS NOT NULL AND album_name != '' ORDER BY album_name ASC")->fetchAll();
    // Filter by album if requested
    $selectedAlbum = $_GET['album'] ?? null;
    if ($selectedAlbum !== null && $selectedAlbum !== '') {
        $stmt = db()->prepare("SELECT * FROM gallery WHERE album_name = ? ORDER BY created_at DESC");
        $stmt->execute([$selectedAlbum]);
        $photos = $stmt->fetchAll();
    } else {
        $photos = db()->query("SELECT * FROM gallery ORDER BY created_at DESC")->fetchAll();
    }
}

// Include layout
if (strpos($page, 'admin-') === 0) {
    // Admin pages don't use main layout
    $pagePath = BASE_PATH . '/resources/views/pages/' . $page . '.php';
    if (file_exists($pagePath)) {
        include $pagePath;
    } else {
        die('Page template not found: ' . $page);
    }
} else {
    include BASE_PATH . '/resources/views/layouts/simple-main.php';
}
