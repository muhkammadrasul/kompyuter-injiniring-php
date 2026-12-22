<?php
declare(strict_types=1);

require __DIR__ . '/inc/bootstrap.php';

use App\News;

$q    = mb_substr(trim((string)($_GET['q'] ?? '')), 0, 100);
$cat  = (string)($_GET['cat'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$r = (new News())->paginate($q, $cat, $page, 6, true);

$pageTitle = 'Yangiliklar';
$active = 'yangiliklar';
require __DIR__ . '/inc/header.php';
?>
<section class="ph"><div><div class="fi" style="--d:0"><div class="crumb"><a href="index.php">Bosh sahifa</a> / Yangiliklar</div><div class="eyebrow">Kompyuter injiniringi yo‘nalishi</div></div>
<div class="fi" style="--d:1"><h2>Yangiliklar</h2></div><div class="fi" style="--d:2"><p>Yo‘nalishga oid yangiliklar, tadbirlar va e’lonlar.</p></div></div>
</section>
<div class="wrap"><div class="blk">
 <h3 class="sec st">So‘nggi yangiliklar va e’lonlar</h3>
 <form class="toolbar" id="news-filter" method="get" action="yangiliklar.php" role="search">
  <input type="search" name="q" value="<?= e($q) ?>" placeholder="Yangiliklardan qidirish…" maxlength="100" aria-label="Qidiruv">
  <select name="cat" aria-label="Kategoriya">
   <option value="">Barcha kategoriyalar</option>
<?php foreach (News::CATEGORIES as $k => $label): ?>
   <option value="<?= e($k) ?>"<?= $cat === $k ? ' selected' : '' ?>><?= e($label) ?></option>
<?php endforeach; ?>
  </select>
  <button class="btn p" type="submit">Qidirish</button>
 </form>
 <p class="muted" id="news-count" aria-live="polite"><?= (int)$r['total'] ?> ta natija</p>
 <div class="grid" id="news-grid" style="grid-template-columns:repeat(auto-fit,minmax(300px,1fr))">
<?php foreach ($r['items'] as $i => $n):
    $bg = $n['image'] ? ' style="background-image:url(\'uploads/' . e($n['image']) . '\')"' : ' style="--pos:' . (30 + ($n['id'] * 17) % 50) . '% ' . (30 + ($n['id'] * 29) % 40) . '%"'; ?>
  <div class="fi" style="--d:<?= min($i + 3, 8) ?>"><a class="card nc" href="yangilik.php?id=<?= (int)$n['id'] ?>"><div class="ni"<?= $bg ?>><span><?= e(fmt_date($n['published_at'])) ?></span></div><div class="nb"><span class="cat"><?= e(News::CATEGORIES[$n['category']] ?? '') ?></span><h3><?= e($n['title']) ?></h3><p><?= e($n['summary']) ?></p><span class="more">Batafsil o‘qish →</span></div></a></div>
<?php endforeach; ?>
 </div>
<?php if (!$r['items']): ?>
 <div class="note" id="news-empty">Hech narsa topilmadi. Boshqa so‘z bilan qidirib ko‘ring.</div>
<?php endif; ?>
 <div id="news-pager"><?= pagination($r['page'], $r['pages']) ?></div>
</div>
<div class="cta fi" style="--d:6"><div><h3>Savollaringiz bormi?</h3><p>Yo‘nalish bo‘yicha savollar bilan biz bilan bog‘laning.</p></div><a class="bb y" href="aloqa.php">Aloqa bo‘limiga o‘tish →</a></div></div>
<?php require __DIR__ . '/inc/footer.php'; ?>
