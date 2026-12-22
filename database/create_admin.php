<?php
declare(strict_types=1);

/**
 * Administrator yaratish (faqat buyruq satridan):
 *   php database/create_admin.php <login> "<To'liq ism>" [admin|editor]
 * Parol so'raladi (ekranda ko'rinmaydi) yoki ADMIN_PASSWORD muhit o'zgaruvchisidan olinadi.
 * Parol hech qachon kodda yoki SQL faylda saqlanmaydi.
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require dirname(__DIR__) . '/inc/bootstrap.php';

$username = $argv[1] ?? '';
$fullName = $argv[2] ?? '';
$role     = $argv[3] ?? 'admin';

if (!preg_match('/^[a-zA-Z0-9_.-]{3,50}$/', $username) || $fullName === '' || !in_array($role, ['admin', 'editor'], true)) {
    fwrite(STDERR, "Foydalanish: php database/create_admin.php <login> \"<To'liq ism>\" [admin|editor]\n");
    exit(1);
}

$password = getenv('ADMIN_PASSWORD') ?: '';
if ($password === '') {
    fwrite(STDOUT, 'Parol (kamida 10 belgi): ');
    if (DIRECTORY_SEPARATOR !== '\\') {
        shell_exec('stty -echo');
    }
    $password = trim((string)fgets(STDIN));
    if (DIRECTORY_SEPARATOR !== '\\') {
        shell_exec('stty echo');
    }
    fwrite(STDOUT, "\n");
}
if (mb_strlen($password) < 10) {
    fwrite(STDERR, "Parol kamida 10 belgidan iborat bo'lishi kerak.\n");
    exit(1);
}

try {
    $id = (new App\Auth())->createAdmin($username, $fullName, $password, $role);
    fwrite(STDOUT, "Tayyor: '$username' ($role) yaratildi, id=$id\n");
} catch (PDOException $e) {
    fwrite(STDERR, ($e->getCode() === '23000' ? "Bu login band.\n" : "Xatolik: " . $e->getMessage() . "\n"));
    exit(1);
}
