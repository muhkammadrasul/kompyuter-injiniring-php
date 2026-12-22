<?php
declare(strict_types=1);

require __DIR__ . '/inc/bootstrap.php';

use App\Resource;

$q = mb_substr(trim((string)($_GET['q'] ?? '')), 0, 100);
$groups = (new Resource())->grouped($q);

$icons = [
    'online'     => '<rect x="4" y="5" width="16" height="11" rx="1"/><path d="M2 20h20"/>',
    'material'   => '<path d="M12 6c-2-1.5-5-2-9-2v14c4 0 7 .5 9 2 2-1.5 5-2 9-2V4c-4 0-7 .5-9 2z"/><path d="M12 6v14"/>',
    'literature' => '<path d="M6 3h8l5 5v13H6zM14 3v5h5M9 13h6M9 17h6"/>',
    'platform'   => '<path d="M8 8l-5 4 5 4M16 8l5 4-5 4M14 5l-4 14"/>',
];

$pageTitle = 'Foydali resurslar';
$active = 'resurslar';
require __DIR__ . '/inc/header.php';

$total = array_sum(array_map('count', $groups));
?>
<section class="ph"><div><div class="fi" style="--d:0"><div class="crumb"><a href="index.php">Bosh sahifa</a> / Foydali resurslar</div><div class="eyebrow">Kompyuter injiniringi yo‘nalishi</div></div>
<div class="fi" style="--d:1"><h2>Foydali resurslar</h2></div><div class="fi" style="--d:2"><p>O‘quv materiallari va foydali internet manbalari.</p></div></div>
</section>
<div class="wrap">
 <form class="toolbar" method="get" action="resurslar.php" role="search" id="res-filter">
  <input type="search" name="q" value="<?= e($q) ?>" placeholder="Resurslardan qidirish…" maxlength="100" aria-label="Qidiruv" id="res-search">
  <button class="btn p" type="submit">Qidirish</button>
 </form>
<?php if ($total === 0): ?>
 <div class="note">Hech narsa topilmadi. Boshqa so‘z bilan qidirib ko‘ring.</div>
<?php endif; ?>
<?php foreach (Resource::TYPES as $type => $label):
    if (!$groups[$type]) {
        continue;
    } ?>
 <div class="blk res-group"><div class="fi" style="--d:3"><h3 class="sec st"><?= e($label) ?></h3></div>
  <div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(300px,1fr))">
<?php foreach ($groups[$type] as $i => $r):
    $hasFile = !empty($r['file_path']);
    $href = $hasFile ? 'download.php?id=' . (int)$r['id'] : (string)$r['url'];
    $external = !$hasFile && preg_match('#^https?://#i', $href);
    $attrs = $external ? ' target="_blank" rel="noopener noreferrer"' : ($hasFile ? ' download' : ''); ?>
   <div class="fi res-item" style="--d:<?= min($i + 3, 8) ?>" data-text="<?= e(mb_strtolower($r['title'] . ' ' . $r['description'])) ?>"><a class="card tile" href="<?= e($href) ?>"<?= $attrs ?>><span class="ib"><svg viewBox="0 0 24 24"><?= $icons[$type] ?></svg></span><div><h4><?= e($r['title']) ?> <?= $hasFile ? '⬇' : ($external ? '↗' : '→') ?></h4><p><?= e($r['description']) ?></p>
<?php if ($hasFile): ?>
    <span class="meta"><?= e(strtoupper(pathinfo((string)$r['file_path'], PATHINFO_EXTENSION))) ?> · <?= e(fmt_bytes((int)$r['file_size'])) ?> · <?= (int)$r['downloads'] ?> marta yuklab olingan</span>
<?php endif; ?>
   </div></a></div>
<?php endforeach; ?>
  </div>
 </div>
<?php endforeach; ?>
 <div class="cta fi" style="--d:6"><div><h3>Savollaringiz bormi?</h3><p>Yo‘nalish bo‘yicha savollar bilan biz bilan bog‘laning.</p></div><a class="bb y" href="aloqa.php">Aloqa bo‘limiga o‘tish →</a></div>
</div>
<?php require __DIR__ . '/inc/footer.php'; ?>
