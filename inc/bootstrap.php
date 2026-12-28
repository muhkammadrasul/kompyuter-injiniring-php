<?php
declare(strict_types=1);

define('ROOT', dirname(__DIR__));

spl_autoload_register(static function (string $class): void {
    if (str_starts_with($class, 'App\\')) {
        $file = ROOT . DIRECTORY_SEPARATOR . 'src' . DIRECTORY_SEPARATOR . substr($class, 4) . '.php';
        if (is_file($file)) {
            require $file;
        }
    }
});

require ROOT . '/src/helpers.php';
App\Config::load(ROOT . '/config/config.php');

$debug = (bool)App\Config::get('debug');
ini_set('display_errors', $debug ? '1' : '0');
error_reporting(E_ALL);

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');

session_set_cookie_params([
    'lifetime' => 0,
    'secure'   => !empty($_SERVER['HTTPS']),
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

set_exception_handler(static function (Throwable $e) use ($debug): void {
    error_log((string)$e);
    if (defined('API_REQUEST')) {
        json_response(['ok' => false, 'message' => 'Serverda xatolik yuz berdi. Keyinroq qayta urinib ko‘ring.', 'errors' => []], 500);
    }
    if (!headers_sent()) {
        http_response_code(500);
    }
    echo $debug
        ? '<pre>' . htmlspecialchars((string)$e) . '</pre>'
        : '<!DOCTYPE html><meta charset="utf-8"><title>Xatolik</title><body style="font-family:sans-serif;padding:40px"><h1>Serverda xatolik</h1><p>Iltimos, keyinroq qayta urinib ko‘ring.</p><p><a href="index.php">Bosh sahifa</a></p>';
});
