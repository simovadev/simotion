<?php

/**
 * Laravel server router for Railway deployment
 * Handles static files correctly with proper MIME types
 */

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/');

// Set correct MIME types for static files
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

// Check if it's a static file request
if ($uri !== '/' && file_exists(__DIR__ . '/public' . $uri)) {
    $filePath = __DIR__ . '/public' . $uri;

    // Only serve files (not directories)
    if (is_file($filePath)) {
        $ext = strtolower(pathinfo($uri, PATHINFO_EXTENSION));

        // Set MIME type if known
        if (isset($mimeTypes[$ext])) {
            header('Content-Type: ' . $mimeTypes[$ext]);
        }

        // Add caching for static assets
        if (in_array($ext, ['css', 'js', 'png', 'jpg', 'jpeg', 'gif', 'svg', 'woff', 'woff2', 'ttf', 'ico'])) {
            header('Cache-Control: public, max-age=31536000');
        }

        readfile($filePath);
        return true;
    }
}

// All other requests go through Laravel
require_once __DIR__ . '/public/index.php';
