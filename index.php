<?php
/**
 * Laravel Root Front-Controller Proxy
 *
 * For environments (like shared hosting or standard Apache virtual hosts)
 * where the domain DocumentRoot points to the project root instead of /public.
 * Securely executes the request through the public front controller.
 */

define('LARAVEL_START', microtime(true));

$publicIndex = __DIR__ . '/public/index.php';

if (file_exists($publicIndex)) {
    require_once $publicIndex;
} else {
    http_response_code(500);
    header('Content-Type: text/plain; charset=utf-8');
    exit('Fatal Configuration Error: The public directory front controller was not found.');
}
