<?php
declare(strict_types=1);

/** HTML uchun ekranlash (XSS himoyasi). */
function e(?string $s): string
{
    return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $to): never
{
    header('Location: ' . $to);
    exit;
}

function flash(string $type, string $msg): void
{
    $_SESSION['_flash'][] = ['type' => $type, 'msg' => $msg];
}

/** @return array<int,array{type:string,msg:string}> */
function flashes(): array
{
    $f = $_SESSION['_flash'] ?? [];
    unset($_SESSION['_flash']);
    return $f;
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function client_ip(): string
{
    return substr((string)($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'), 0, 45);
}

function fmt_date(?string $date): string
{
    if (!$date) {
        return '';
    }
    $months = ['', 'yanvar', 'fevral', 'mart', 'aprel', 'may', 'iyun', 'iyul', 'avgust', 'sentyabr', 'oktyabr', 'noyabr', 'dekabr'];
    $t = strtotime($date);
    return $t ? (int)date('j', $t) . ' ' . $months[(int)date('n', $t)] . ' ' . date('Y', $t) : '';
}

function fmt_bytes(?int $b): string
{
    if (!$b) {
        return '';
    }
    return $b >= 1048576 ? round($b / 1048576, 1) . ' MB' : max(1, (int)round($b / 1024)) . ' KB';
}

function truncate(string $s, int $len): string
{
    return mb_strlen($s) > $len ? rtrim(mb_substr($s, 0, $len - 1)) . '…' : $s;
}

/** Oddiy matnni xavfsiz paragraflarga aylantiradi. */
function paragraphs(string $text): string
{
    $out = '';
    foreach (preg_split('/\R{2,}/', trim($text)) as $p) {
        $out .= '<p>' . nl2br(e(trim($p))) . '</p>';
    }
    return $out;
}

/** Joriy so'rov parametrlarini saqlagan holda sahifa havolasi. */
function page_url(int $page): string
{
    $q = array_merge($_GET, ['page' => $page]);
    $q = array_filter($q, static fn($v) => $v !== '' && $v !== null);
    return '?' . http_build_query($q);
}

function pagination(int $page, int $pages): string
{
    if ($pages <= 1) {
        return '';
    }
    $h = '<nav class="pager" aria-label="Sahifalash">';
    if ($page > 1) {
        $h .= '<a href="' . e(page_url($page - 1)) . '" rel="prev">← Oldingi</a>';
    }
    for ($i = 1; $i <= $pages; $i++) {
        $h .= $i === $page
            ? '<span class="cur" aria-current="page">' . $i . '</span>'
            : '<a href="' . e(page_url($i)) . '">' . $i . '</a>';
    }
    if ($page < $pages) {
        $h .= '<a href="' . e(page_url($page + 1)) . '" rel="next">Keyingi →</a>';
    }
    return $h . '</nav>';
}

function json_response(array $data, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}
