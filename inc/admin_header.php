<?php
/**
 * Admin panel sarlavhasi. O'zgaruvchilar: $adminTitle, $adminActive.
 * Chaqirishdan oldin Auth::requireLogin() / requireAdmin() chaqirilgan bo'lishi shart.
 */
declare(strict_types=1);

use App\Auth;

$user = Auth::user();
$nav = [
    'index'     => ['index.php', 'Boshqaruv paneli', false],
    'news'      => ['news.php', 'Yangiliklar', false],
    'subjects'  => ['subjects.php', 'O‘quv reja', false],
    'resources' => ['resources.php', 'Resurslar', false],
    'messages'  => ['messages.php', 'Murojaatlar', true],
    'settings'  => ['settings.php', 'Sozlamalar', true],
];

/** Maydon ostidagi xato matni. */
function ferr(array $errors, string $k): string
{
    return isset($errors[$k]) ? '<span class="ferr" style="display:block">' . e($errors[$k]) . '</span>' : '';
}
?>
<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?= e($adminTitle ?? 'Admin') ?> – Admin panel</title>
<link rel="stylesheet" href="admin.css">
</head>
<body class="adm">
<aside class="side">
 <a class="brand" href="index.php">Admin panel</a>
 <nav aria-label="Admin menyu">
<?php foreach ($nav as $key => [$href, $label, $adminOnly]):
    if ($adminOnly && !Auth::isAdmin()) {
        continue;
    } ?>
  <a href="<?= e($href) ?>"<?= $key === ($adminActive ?? '') ? ' class="on" aria-current="page"' : '' ?>><?= e($label) ?></a>
<?php endforeach; ?>
  <a href="../index.php" target="_blank" rel="noopener">Saytni ko‘rish ↗</a>
 </nav>
 <div class="who"><b><?= e($user['full_name'] ?? '') ?></b><small><?= e($user['role'] ?? '') ?></small>
  <form method="post" action="logout.php"><?= App\Csrf::field() ?><button type="submit" class="lnk">Chiqish</button></form>
 </div>
</aside>
<main class="cont">
 <h1><?= e($adminTitle ?? '') ?></h1>
<?php foreach (flashes() as $f): ?>
 <div class="alert <?= $f['type'] === 'ok' ? 'ok' : 'err' ?>" role="<?= $f['type'] === 'ok' ? 'status' : 'alert' ?>"><?= e($f['msg']) ?></div>
<?php endforeach; ?>
