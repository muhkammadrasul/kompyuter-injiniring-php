<?php
declare(strict_types=1);

namespace App;

/** Administrator autentifikatsiyasi va ruxsatlar (rollar: admin, editor). */
final class Auth extends Model
{
    public function isLockedOut(string $ip): bool
    {
        $max = (int)Config::get('security.login_max_attempts', 5);
        $win = (int)Config::get('security.login_window_min', 15);
        $n = (int)$this->run(
            'SELECT COUNT(*) FROM login_attempts WHERE ip = :ip AND attempted_at > (NOW() - INTERVAL ' . $win . ' MINUTE)',
            [':ip' => $ip]
        )->fetchColumn();
        return $n >= $max;
    }

    public function attempt(string $username, string $password, string $ip): bool
    {
        $u = $this->run('SELECT * FROM admins WHERE username = :u', [':u' => $username])->fetch();

        if ($u) {
            $ok = password_verify($password, $u['password_hash']);
        } else {
            // Foydalanuvchi topilmasa ham javob vaqti taxminan teng bo'lishi uchun (username enumeration himoyasi)
            password_verify($password, password_hash(bin2hex(random_bytes(8)), PASSWORD_DEFAULT));
            $ok = false;
        }

        if (!$ok) {
            $this->run(
                'INSERT INTO login_attempts (ip, username) VALUES (:ip, :u)',
                [':ip' => $ip, ':u' => mb_substr($username, 0, 50)]
            );
            return false;
        }

        $this->run('DELETE FROM login_attempts WHERE ip = :ip', [':ip' => $ip]);
        if (password_needs_rehash($u['password_hash'], PASSWORD_DEFAULT)) {
            $this->run('UPDATE admins SET password_hash = :h WHERE id = :id', [
                ':h' => password_hash($password, PASSWORD_DEFAULT), ':id' => (int)$u['id'],
            ]);
        }
        $this->run('UPDATE admins SET last_login = NOW() WHERE id = :id', [':id' => (int)$u['id']]);

        session_regenerate_id(true); // session fixation himoyasi
        $_SESSION['admin'] = [
            'id' => (int)$u['id'], 'username' => $u['username'],
            'full_name' => $u['full_name'], 'role' => $u['role'],
        ];
        return true;
    }

    public static function user(): ?array
    {
        return $_SESSION['admin'] ?? null;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function isAdmin(): bool
    {
        return (self::user()['role'] ?? '') === 'admin';
    }

    /** Kirmagan foydalanuvchini login sahifasiga yo'naltiradi. */
    public static function requireLogin(): void
    {
        if (!self::check()) {
            redirect('login.php');
        }
    }

    /** Faqat "admin" roli uchun sahifalar (murojaatlar, sozlamalar). */
    public static function requireAdmin(): void
    {
        self::requireLogin();
        if (!self::isAdmin()) {
            http_response_code(403);
            exit('Bu bo‘limga kirish uchun administrator huquqi kerak.');
        }
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
    }

    public function createAdmin(string $username, string $fullName, string $password, string $role = 'admin'): int
    {
        $this->run(
            'INSERT INTO admins (username, full_name, password_hash, role) VALUES (:u, :f, :h, :r)',
            [':u' => $username, ':f' => $fullName, ':h' => password_hash($password, PASSWORD_DEFAULT), ':r' => $role]
        );
        return (int)$this->db->lastInsertId();
    }
}
