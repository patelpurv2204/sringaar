<?php

/**
 * Router script for PHP's built-in dev server.
 *
 * Run the app locally with:
 *   php -S 127.0.0.1:8000 server.php
 *
 * Behaviour:
 *   - A request that maps to an existing file inside public/ (CSS, JS, images,
 *     fonts, uploads) is served directly by PHP's built-in server.
 *   - Everything else (/sarees, /product/p1, /api/products, /login, …) is
 *     handed to the Laravel front controller at public/index.php.
 *
 * Without this file, `php -S` would send asset requests through the framework,
 * so /css/style.css and /js/script.js would not load.
 */

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '');

// Serve real files under public/ as-is (return false = let the built-in server handle it).
if ($uri !== '/' && is_file(__DIR__ . '/public' . $uri)) {
    return false;
}

// Everything else boots Laravel.
require_once __DIR__ . '/public/index.php';
