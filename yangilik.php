<?php
declare(strict_types=1);

require __DIR__ . '/inc/bootstrap.php';

use App\News;

$model = new News();
$id = (int)($_GET['id'] ?? 0);
$item = $id > 0 ? $model->find($id, true) : null;

if (!$item) {
    http_response_code(404);
    $pageTitle = 'Yangilik topilmadi';
    $active = 'yangiliklar';
    require __DIR__ . '/inc/header.php';
    echo '<div class="wrap"><div class="blk"><div class="note">Bunday yangilik topilmadi yoki o‘chirilgan. <a href="yangiliklar.php"><b>Barcha yangiliklarga qaytish →</b></a></div></div></div>';
    require __DIR__ . '/inc/footer.php';
    exit;
}

$related = $model->latest(3, $id);
$pageTitle = $item['title'];
$active = 'yangiliklar';
require __DIR__ . '/inc/header.php';
$bg = $item['image'] ? ' style="background-image:url(\'uploads/' . e($item['image']) . '\')"' : '';
?>
<section class="ph"><div><div class="fi" style="--d:0"><div class="crumb"><a href="index.php">Bosh sahifa</a> / <a href="yangiliklar.php">Yangiliklar</a> / <?= e(truncate($item['title'], 40)) ?></div><div class="eyebrow"><?= e(News::CATEGORIES[$item['category']] ?? '') ?> · <?= e(fmt_date($item['published_at'])) ?></div></div>
<div class="fi" style="--d:1"><h2><?= e($item['title']) ?></h2></div></div>
</section>
<div class="wrap"><div class="blk">
 <article class="card article">
<?php if ($item['image']): ?>
  <div class="cover"<?= $bg ?> role="img" aria-label="<?= e($item['title']) ?>"></div>
<?php endif; ?>
  <p class="lead2"><?= e($item['summary']) ?></p>
  <?= paragraphs($item['body']) ?>
  <p><a class="bb" href="yangiliklar.php">← Barcha yangiliklar</a></p>
 </article>
</div>
<?php if ($related): ?>
<div class="blk"><h3 class="sec st">Boshqa yangiliklar</h3>
 <div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(280px,1fr))">
<?php foreach ($related as $n): ?>
  <div class="fi"><a class="card nc" href="yangilik.php?id=<?= (int)$n['id'] ?>"><div class="ni" style="--pos:50% 40%"><span><?= e(fmt_date($n['published_at'])) ?></span></div><div class="nb"><h3><?= e($n['title']) ?></h3><p><?= e($n['summary']) ?></p><span class="more">Batafsil o‘qish →</span></div></a></div>
<?php endforeach; ?>
 </div>
</div>
<?php endif; ?>
</div>
<?php require __DIR__ . '/inc/footer.php'; ?>
