<?php
declare(strict_types=1);

require __DIR__ . '/inc/bootstrap.php';

use App\Subject;

$q = mb_substr(trim((string)($_GET['q'] ?? '')), 0, 100);
$plan = (new Subject())->bySemester($q);

// CSV eksport (Excel uchun UTF-8 BOM bilan) — sarlavha chiqarilishidan oldin.
if (($_GET['export'] ?? '') === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="oquv-reja.csv"');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF");
    fputcsv($out, ['Semestr', 'Kod', 'Fan nomi', 'Turi', 'Ma’ruza (soat)', 'Amaliy (soat)', 'Mustaqil (soat)', 'Jami soat', 'Kredit'], ';');
    foreach ((new Subject())->bySemester() as $sem => $rows) {
        foreach ($rows as $s) {
            // Excel formulasi in'ektsiyasidan himoya: = + - @ bilan boshlanuvchi matnga ' qo'shiladi
            $name = preg_match('/^[=+\-@]/', $s['name']) ? "'" . $s['name'] : $s['name'];
            fputcsv($out, [$sem, $s['code'], $name, Subject::KINDS[$s['kind']], $s['lecture_hours'], $s['practice_hours'], $s['self_hours'], $s['total_hours'], $s['credits']], ';');
        }
    }
    fclose($out);
    exit;
}

$allHours = 0;
$allCredits = 0;
$count = 0;
foreach ($plan as $rows) {
    foreach ($rows as $s) {
        $allHours += (int)$s['total_hours'];
        $allCredits += (int)$s['credits'];
        $count++;
    }
}

$pageTitle = 'O‘quv jarayoni';
$active = 'oquv';
require __DIR__ . '/inc/header.php';
?>
<section class="ph"><div><div class="fi" style="--d:0"><div class="crumb"><a href="index.php">Bosh sahifa</a> / O‘quv jarayoni</div><div class="eyebrow">Kompyuter injiniringi yo‘nalishi</div></div>
<div class="fi" style="--d:1"><h2>O‘quv jarayoni</h2></div><div class="fi" style="--d:2"><p>Fanlar, o‘quv reja va o‘rganiladigan asosiy bilimlar.</p></div></div>
</section>
<div class="wrap"><div class="blk"><div class="fi" style="--d:3"><h3 class="sec st">Asosiy bo‘limlar</h3></div><div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(240px,1fr))"><div class="fi" style="--d:3"><a class="card tile" href="#reja"><span class="ib"><svg viewBox="0 0 24 24"><path d="M2 9l10-5 10 5-10 5z"/><path d="M6 11v5c3 2.5 9 2.5 12 0v-5"/></svg></span><div><h4>Fanlar</h4><p>Asosiy va tanlov fanlari ro‘yxati.</p></div></a>
</div><div class="fi" style="--d:4"><a class="card tile" href="#reja"><span class="ib"><svg viewBox="0 0 24 24"><path d="M6 3h8l5 5v13H6zM14 3v5h5M9 13h6M9 17h6"/></svg></span><div><h4>O‘quv reja</h4><p>Semestrlar va ta’lim bosqichlari.</p></div></a>
</div><div class="fi" style="--d:5"><div class="card tile"><span class="ib"><svg viewBox="0 0 24 24"><path d="M9 3h6M10 3v6l-5 10a1 1 0 001 1h12a1 1 0 001-1l-5-10V3"/></svg></span><div><h4>Amaliy mashg‘ulotlar</h4><p>Laboratoriya va amaliy darslar.</p></div></div>
</div><div class="fi" style="--d:6"><div class="card tile"><span class="ib"><svg viewBox="0 0 24 24"><path d="M3 6a1 1 0 011-1h5l2 2h8a1 1 0 011 1v10a1 1 0 01-1 1H4a1 1 0 01-1-1z"/></svg></span><div><h4>Loyihalar</h4><p>Talabalar loyihalari va innovatsion ishlanmalar.</p></div></div>
</div></div>
</div><div class="blk"><div class="fi" style="--d:3"><h3 class="sec st">Ta’lim jarayoni bosqichlari</h3></div><div class="steps"><div class="fi" style="--d:3"><div class="step"><h4>Nazariy bilim</h4><p>Fanlar bo‘yicha asosiy bilimlarni o‘zlashtirish.</p></div></div>
<div class="fi" style="--d:4"><div class="step"><h4>Amaliy mashg‘ulot</h4><p>Laboratoriya va kompyuter xonalarida mashq qilish.</p></div></div>
<div class="fi" style="--d:5"><div class="step"><h4>Loyiha ishi</h4><p>O‘rganilganlarni real loyihalarda qo‘llash.</p></div></div>
<div class="fi" style="--d:6"><div class="step"><h4>Amaliyot va bitiruv ishi</h4><p>Malakaviy amaliyot va bitiruv ishini himoya qilish.</p></div></div>
</div></div>

<div class="blk" id="reja">
 <h3 class="sec st">O‘quv reja va fanlar</h3>
 <div class="stats">
  <div class="stat"><b><?= $count ?></b><span>fan</span></div>
  <div class="stat"><b><?= count($plan) ?></b><span>semestr</span></div>
  <div class="stat"><b><?= $allHours ?></b><span>jami soat</span></div>
  <div class="stat"><b><?= $allCredits ?></b><span>jami kredit</span></div>
 </div>
 <form class="toolbar noprint" method="get" action="oquv.php#reja" role="search" id="plan-filter">
  <input type="search" name="q" value="<?= e($q) ?>" placeholder="Fan nomi yoki kodi bo‘yicha qidirish…" maxlength="100" aria-label="Fan qidirish" id="plan-search">
  <button class="btn p" type="submit">Qidirish</button>
  <a class="btn" href="oquv.php?export=csv" download>CSV yuklab olish</a>
  <button class="btn" type="button" data-print>PDF / Chop etish</button>
 </form>
 <div class="tabs noprint" role="tablist" aria-label="Semestrlar" id="sem-tabs">
  <button type="button" class="on" data-sem="all" role="tab" aria-selected="true">Barchasi</button>
<?php foreach (array_keys($plan) as $sem): ?>
  <button type="button" data-sem="<?= (int)$sem ?>" role="tab" aria-selected="false"><?= (int)$sem ?>-semestr</button>
<?php endforeach; ?>
 </div>
<?php if (!$plan): ?>
 <div class="note">Hech narsa topilmadi.</div>
<?php endif; ?>
<?php foreach ($plan as $sem => $rows):
    $h = array_sum(array_column($rows, 'total_hours'));
    $c = array_sum(array_column($rows, 'credits')); ?>
 <section class="sem" data-sem="<?= (int)$sem ?>" aria-label="<?= (int)$sem ?>-semestr">
  <h4 class="semh"><?= (int)$sem ?>-semestr</h4>
  <div class="tbl-wrap"><table class="tbl">
   <thead><tr><th>Kod</th><th>Fan nomi</th><th>Turi</th><th class="n">Ma’ruza</th><th class="n">Amaliy</th><th class="n">Mustaqil</th><th class="n">Jami soat</th><th class="n">Kredit</th></tr></thead>
   <tbody>
<?php foreach ($rows as $s): ?>
    <tr><td data-l="Kod"><?= e($s['code']) ?></td><td data-l="Fan"><?= e($s['name']) ?></td><td data-l="Turi"><span class="pill <?= e($s['kind']) ?>"><?= e(Subject::KINDS[$s['kind']]) ?></span></td><td class="n" data-l="Ma’ruza"><?= (int)$s['lecture_hours'] ?></td><td class="n" data-l="Amaliy"><?= (int)$s['practice_hours'] ?></td><td class="n" data-l="Mustaqil"><?= (int)$s['self_hours'] ?></td><td class="n" data-l="Jami"><?= (int)$s['total_hours'] ?></td><td class="n" data-l="Kredit"><?= (int)$s['credits'] ?></td></tr>
<?php endforeach; ?>
   </tbody>
   <tfoot><tr><td colspan="6">Semestr bo‘yicha jami</td><td class="n"><?= (int)$h ?></td><td class="n"><?= (int)$c ?></td></tr></tfoot>
  </table></div>
 </section>
<?php endforeach; ?>
 <p class="empty-msg" id="plan-empty" hidden>Bu so‘rov bo‘yicha fan topilmadi.</p>
 <p><span class="tag">Namunaviy reja — rasmiy o‘quv reja bilan tekshirib tasdiqlang</span></p>
</div>
<div class="cta fi" style="--d:6"><div><h3>Savollaringiz bormi?</h3><p>Yo‘nalish bo‘yicha savollar bilan biz bilan bog‘laning.</p></div><a class="bb y" href="aloqa.php">Aloqa bo‘limiga o‘tish →</a></div></div>
<?php require __DIR__ . '/inc/footer.php'; ?>
