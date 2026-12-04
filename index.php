<?php

/**
 * BODY FIT - Gym Membership Tracker
 * Front Controller / Entry Point
 */

define('ROOT', __DIR__ . '/');

// Auto-detect BASE_URL so CSS/JS paths work regardless of folder name or port
$protocol  = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host      = $_SERVER['HTTP_HOST'];                          // e.g. localhost or localhost:8080
$scriptDir = dirname($_SERVER['SCRIPT_NAME']);               // e.g. /bodyfit or /htdocs/bodyfit
$base      = rtrim($scriptDir, '/\\') . '/';                 // ensure trailing slash
define('BASE_URL', $protocol . '://' . $host . $base);

session_start();

// Load core files
require_once ROOT . 'config/database.php';
require_once ROOT . 'config/config.php';
require_once ROOT . 'autoload.php';

// Redirect bare index to Landing page
if (!isset($_GET['url'])) {
    require_once ROOT . 'Landing.php';
    exit;
}

// Simple router
$url = rtrim($_GET['url'], '/');
$parts = explode('/', $url);

$controllerName = ucfirst($parts[0] ?? 'Auth') . 'Controller';
$method = $parts[1] ?? 'index';
$param = $parts[2] ?? null;

$controllerFile = ROOT . 'controllers/' . $controllerName . '.php';

if (file_exists($controllerFile)) {
    require_once $controllerFile;
    $controller = new $controllerName();
    if (method_exists($controller, $method)) {
        $controller->$method($param);
    } else {
        http_response_code(404);
        echo "Method not found.";
    }
} else {
    http_response_code(404);
    echo "Controller not found: $controllerName";
}