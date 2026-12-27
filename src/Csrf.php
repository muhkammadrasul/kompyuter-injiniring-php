<?php
declare(strict_types=1);

namespace App;

/** CSRF himoyasi: har sessiya uchun tasodifiy token. */
final class Csrf
{
    public static function token(): string
    {
        if (empty($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf'];
    }

    public static function field(): string
    {
        return '<input type="hidden" name="_csrf" value="' . htmlspecialchars(self::token(), ENT_QUOTES) . '">';
    }

    public static function valid(?string $token): bool
    {
        return is_string($token) && $token !== '' && hash_equals(self::token(), $token);
    }

    /** POST so'rovda tokenni tekshiradi; noto'g'ri bo'lsa 403 bilan to'xtatadi. */
    public static function guard(): void
    {
        $sent = $_POST['_csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;
        if (!self::valid(is_string($sent) ? $sent : null)) {
            http_response_code(403); // 419 standart emas: Apache uni 500 ga aylantiradi
            exit('Sessiya muddati tugagan yoki so‘rov noto‘g‘ri. Sahifani yangilab, qayta urinib ko‘ring.');
        }
    }
}
