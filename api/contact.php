<?php
declare(strict_types=1);

// AJAX: aloqa formasi. POST (form-data yoki JSON), CSRF tokeni talab qilinadi.
define('API_REQUEST', true);
require dirname(__DIR__) . '/inc/bootstrap.php';

use App\ContactForm;
use App\Csrf;

if (!is_post()) {
    header('Allow: POST');
    json_response(['ok' => false, 'message' => 'Faqat POST ruxsat etiladi.'], 405);
}

$input = $_POST;
if (str_contains($_SERVER['CONTENT_TYPE'] ?? '', 'application/json')) {
    $decoded = json_decode((string)file_get_contents('php://input'), true);
    $input = is_array($decoded) ? $decoded : [];
}

$token = $input['_csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;
if (!Csrf::valid(is_string($token) ? $token : null)) {
    json_response(['ok' => false, 'message' => 'Sessiya muddati tugagan. Sahifani yangilang.'], 403);
}

$res = (new ContactForm())->submit($input, client_ip());
json_response(['ok' => $res['ok'], 'message' => $res['message'], 'errors' => $res['errors']], $res['status']);
