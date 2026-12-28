<?php
declare(strict_types=1);

/**
 * Asosiy sozlamalar. Maxfiy ma'lumotlar (parol) shu faylga YOZILMAYDI:
 * config/config.local.php (gitga kiritilmaydi) yoki muhit o'zgaruvchilari orqali beriladi.
 */
$config = [
    'debug' => false,
    'db' => [
        'host'    => getenv('DB_HOST') ?: '127.0.0.1',
        'port'    => (int)(getenv('DB_PORT') ?: 3306),
        'name'    => getenv('DB_NAME') ?: 'kompyuter_injiniring',
        'user'    => getenv('DB_USER') ?: 'root',
        'pass'    => getenv('DB_PASS') ?: '',
        'charset' => 'utf8mb4',
    ],
    'upload' => [
        'dir'         => dirname(__DIR__) . DIRECTORY_SEPARATOR . 'uploads',
        // resurs fayllari: veb-ildizdan tashqarida, faqat download.php orqali beriladi
        'private_dir' => getenv('STORAGE_DIR') ?: dirname(($_SERVER['DOCUMENT_ROOT'] ?? '') ?: dirname(__DIR__)) . DIRECTORY_SEPARATOR . 'kompyuter_storage',
        'max_image'   => 5 * 1024 * 1024,   // 5 MB
        'max_file'    => 20 * 1024 * 1024,  // 20 MB
        'image_types' => ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'],
        'file_types'  => [
            'application/pdf' => 'pdf',
            'application/msword' => 'doc',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
            'application/vnd.ms-powerpoint' => 'ppt',
            'application/vnd.openxmlformats-officedocument.presentationml.presentation' => 'pptx',
            'application/vnd.ms-excel' => 'xls',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' => 'xlsx',
            'application/zip' => 'zip',
            'text/plain' => 'txt',
        ],
    ],
    'security' => [
        'login_max_attempts' => 5,   // login_window_min daqiqa ichida
        'login_window_min'   => 15,
        'contact_per_hour'   => 5,   // bitta IP uchun soatiga murojaatlar soni
    ],
];

$local = __DIR__ . DIRECTORY_SEPARATOR . 'config.local.php';
if (is_file($local)) {
    $config = array_replace_recursive($config, require $local);
}
return $config;
