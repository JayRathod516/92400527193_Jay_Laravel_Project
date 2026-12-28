<?php

/**
 * Router for PHP's built-in server (php -S) - mimics Apache mod_rewrite.
 * Usage:  php -S localhost:8000 server.php
 * (Normally just use: php artisan serve)
 */

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '');

if ($uri !== '/' && file_exists(__DIR__.'/public'.$uri)) {
    return false;
}

require_once __DIR__.'/public/index.php';
