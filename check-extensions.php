<?php

echo "=== PHP Extensions Check ===\n\n";
echo "PHP Version: " . PHP_VERSION . "\n\n";

$requiredExtensions = ['gd', 'pdo', 'pdo_mysql', 'mbstring', 'exif', 'zip'];

echo "Required Extensions Status:\n";
foreach ($requiredExtensions as $ext) {
    $status = extension_loaded($ext) ? '✓ LOADED' : '✗ MISSING';
    echo sprintf("  - %-15s : %s\n", $ext, $status);
}

echo "\n=== GD Extension Details ===\n";
if (extension_loaded('gd')) {
    $gdInfo = gd_info();
    echo "GD Version: " . $gdInfo['GD Version'] . "\n";
    echo "WebP Support: " . ($gdInfo['WebP Support'] ? 'Yes' : 'No') . "\n";
    echo "JPEG Support: " . ($gdInfo['JPEG Support'] ? 'Yes' : 'No') . "\n";
    echo "PNG Support: " . ($gdInfo['PNG Support'] ? 'Yes' : 'No') . "\n";
} else {
    echo "GD extension is NOT loaded!\n";
}

echo "\n=== Image Functions ===\n";
echo "imagecreatefromstring: " . (function_exists('imagecreatefromstring') ? 'Yes' : 'No') . "\n";
echo "imagewebp: " . (function_exists('imagewebp') ? 'Yes' : 'No') . "\n";
echo "exif_read_data: " . (function_exists('exif_read_data') ? 'Yes' : 'No') . "\n";
