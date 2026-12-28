<?php
declare(strict_types=1);

// Resurs faylini yuklab berish: faqat bazadagi faol yozuv va fayl veb-ildizdan tashqaridagi papkadan o'qiladi.
require __DIR__ . '/inc/bootstrap.php';

use App\Resource;
use App\Uploader;

$id = (int)($_GET['id'] ?? 0);
$model = new Resource();
$r = $id > 0 ? $model->find($id, true) : null;

$rel = $r['file_path'] ?? '';
$full = str_starts_with($rel, 'resources/') ? Uploader::path($rel) : null;

if ($full === null || !is_file($full)) {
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
