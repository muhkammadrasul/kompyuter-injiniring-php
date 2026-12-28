<?php
declare(strict_types=1);

// AJAX: yangiliklar ro'yxati (qidiruv, kategoriya, sahifalash). Faqat e'lon qilinganlar.
define('API_REQUEST', true);
require dirname(__DIR__) . '/inc/bootstrap.php';

use App\News;

$q    = mb_substr(trim((string)($_GET['q'] ?? '')), 0, 100);
$cat  = (string)($_GET['cat'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));

$r = (new News())->paginate($q, $cat, $page, 6, true);

$items = array_map(static fn(array $n): array => [
    'id'       => (int)$n['id'],
    'title'    => $n['title'],
    'summary'  => $n['summary'],
    'category' => News::CATEGORIES[$n['category']] ?? $n['category'],
    'date'     => fmt_date($n['published_at']),
    'image'    => $n['image'] ? 'uploads/' . $n['image'] : null,
    'url'      => 'yangilik.php?id=' . (int)$n['id'],
], $r['items']);

header('Cache-Control: no-store');
json_response(['ok' => true, 'items' => $items, 'total' => $r['total'], 'page' => $r['page'], 'pages' => $r['pages']]);
