<?php

/**
 * Laravel development server router
 * Handles static files correctly with proper MIME types
 */

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

// Serve static files directly with correct MIME types
if ($uri !== '/' && file_exists(__DIR__ . '/public' . $uri)) {
    // Get file extension
    $ext = pathinfo($uri, PATHINFO_EXTENSION);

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
    ];

    if (isset($mimeTypes[$ext])) {
        header('Content-Type: ' . $mimeTypes[$ext]);
    }

    // Add caching headers for static assets
    if (in_array($ext, ['css', 'js', 'png', 'jpg', 'jpeg', 'gif', 'svg', 'woff', 'woff2', 'ttf'])) {
        header('Cache-Control: public, max-age=31536000');
    }

    readfile(__DIR__ . '/public' . $uri);
    return true;
}

// Otherwise, serve through Laravel
require_once __DIR__ . '/public/index.php';
