<?php

/**
 * Laravel server router for Railway deployment
 * Handles static files correctly with proper MIME types
 */

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

// Define the public directory
$publicDir = __DIR__ . '/public';

// If running from public directory, adjust path
if (basename(__DIR__) === 'public') {
    $publicDir = __DIR__;
}

$requestedFile = $publicDir . $uri;

// Serve static files directly with correct MIME types
if ($uri !== '/' && file_exists($requestedFile) && is_file($requestedFile)) {
    // Get file extension
    $ext = strtolower(pathinfo($uri, PATHINFO_EXTENSION));

    // Set correct MIME type
    $mimeTypes = [
        'css' => 'text/css',
        'js' => 'application/javascript',
        'json' => 'application/json',
        'png' => 'image/png',
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'gif' => 'image/gif',
        'svg' => 'image/svg+xml',
        'ico' => 'image/x-icon',
        'woff' => 'font/woff',
        'woff2' => 'font/woff2',
        'ttf' => 'font/ttf',
        'eot' => 'application/vnd.ms-fontobject',
        'mp4' => 'video/mp4',
        'webm' => 'video/webm',
        'xml' => 'application/xml',
        'txt' => 'text/plain',
    ];

    if (isset($mimeTypes[$ext])) {
        header('Content-Type: ' . $mimeTypes[$ext]);
    }

    // Add caching headers for static assets
    if (in_array($ext, ['css', 'js', 'png', 'jpg', 'jpeg', 'gif', 'svg', 'woff', 'woff2', 'ttf', 'ico'])) {
        header('Cache-Control: public, max-age=31536000');
    }

    readfile($requestedFile);
    return true;
}

// Otherwise, serve through Laravel
require_once $publicDir . '/index.php';
