<?php

// Autoloader sederhana untuk Laravel
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $base_dir = __DIR__ . '/../app/';
    
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    
    if (file_exists($file)) {
        require $file;
    }
});

// Illuminate autoloader
spl_autoload_register(function ($class) {
    $prefix = 'Illuminate\\';
    
    if (strncmp($prefix, $class, strlen($prefix)) !== 0) {
        return;
    }
    
    // Untuk development sederhana, kita akan mock beberapa class Illuminate
    // Di production sesungguhnya, gunakan Composer untuk install Laravel
});
