<?php

echo "=== PHP Extensions Check ===\n\n";

echo "PHP Version: " . PHP_VERSION . "\n\n";

$requiredExtensions = [
    'gd',
    'pdo',
    'pdo_mysql',
    'pdo_sqlite',
    'mbstring',
    'xml',
    'zip',
    'fileinfo',
    'exif',
    'tokenizer',
    'ctype',
    'curl',
    'openssl',
];

echo "Required Extensions Status:\n";
foreach ($requiredExtensions as $ext) {
    $status = extension_loaded($ext) ? '✓ LOADED' : '✗ MISSING';
    echo sprintf("  - %-15s : %s\n", $ext, $status);
}

echo "\n=== GD Extension Details ===\n";
if (extension_loaded('gd')) {
    echo "GD Version: " . (function_exists('gd_info') ? gd_info()['GD Version'] : 'Unknown') . "\n";
    
    $gdInfo = function_exists('gd_info') ? gd_info() : [];
    echo "\nGD Capabilities:\n";
    foreach ($gdInfo as $key => $value) {
        if (is_bool($value)) {
            $value = $value ? 'Yes' : 'No';
        }
        echo "  - $key: $value\n";
    }
} else {
    echo "GD extension is NOT loaded!\n";
}

echo "\n=== Image Format Support ===\n";
echo "JPEG: " . (function_exists('imagecreatefromjpeg') ? 'Yes' : 'No') . "\n";
echo "PNG: " . (function_exists('imagecreatefrompng') ? 'Yes' : 'No') . "\n";
echo "WebP: " . (function_exists('imagewebp') ? 'Yes' : 'No') . "\n";
echo "GIF: " . (function_exists('imagecreatefromgif') ? 'Yes' : 'No') . "\n";

echo "\n=== EXIF Support ===\n";
echo "EXIF: " . (function_exists('exif_read_data') ? 'Yes' : 'No') . "\n";

echo "\n";
