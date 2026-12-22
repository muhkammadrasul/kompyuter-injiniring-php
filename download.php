<?php
declare(strict_types=1);

// Resurs faylini yuklab berish: faqat bazadagi faol yozuv va faqat uploads/resources ichidagi fayl.
require __DIR__ . '/inc/bootstrap.php';

use App\Config;
use App\Resource;

$id = (int)($_GET['id'] ?? 0);
$model = new Resource();
$r = $id > 0 ? $model->find($id, true) : null;

$rel = $r['file_path'] ?? '';
$ok = $r && preg_match('#^resources/[a-f0-9]{32}\.[a-z0-9]{2,4}$#', $rel);
$full = $ok ? Config::get('upload.dir') . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $rel) : '';

if (!$ok || !is_file($full)) {
    http_response_code(404);
    exit('Fayl topilmadi.');
}

$model->incrementDownloads($id);

$name = $r['file_name'] ?: basename($full);
$mime = (new finfo(FILEINFO_MIME_TYPE))->file($full) ?: 'application/octet-stream';
header('Content-Type: ' . $mime);
header('Content-Length: ' . filesize($full));
header('Content-Disposition: attachment; filename="download"; filename*=UTF-8\'\'' . rawurlencode($name));
header('X-Content-Type-Options: nosniff');
readfile($full);
