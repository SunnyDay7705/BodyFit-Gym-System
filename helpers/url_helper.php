<?php
/**
 * URL Helpers
 */

function url(string $path = ''): string
{
    return BASE_URL . 'index.php?url=' . ltrim($path, '/');
}

function asset(string $path): string
{
    $file = ROOT . 'assets/' . ltrim($path, '/');
    $v    = is_file($file) ? '?v=' . filemtime($file) : '';   // cache-busting so the browser always loads the newest CSS/JS
    return BASE_URL . 'assets/' . ltrim($path, '/') . $v;
}

function redirect(string $path): void
{
    header("Location: " . url($path));
    exit();
}

function currentUrl(): string
{
    return $_SERVER['REQUEST_URI'];
}