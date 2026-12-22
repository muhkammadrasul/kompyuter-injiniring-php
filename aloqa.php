<?php
declare(strict_types=1);

require __DIR__ . '/inc/bootstrap.php';

use App\Csrf;
use App\ContactForm;
use App\Setting;

$old = [];
$errors = [];

if (is_post()) {
    Csrf::guard();
    $old = array_map(static fn($v) => is_string($v) ? $v : '', $_POST);
    $res = (new ContactForm())->submit($_POST, client_ip());
    if ($res['ok']) {
        flash('ok', $res['message']);
        redirect('aloqa.php#forma'); // Post/Redirect/Get: sahifa yangilanganda qayta yuborilmaydi
    }
    $errors = $res['errors'];
    flash('err', $res['message']);
}

$settings = (new Setting())->all();
$pageTitle = 'Aloqa';
$active = 'aloqa';
require __DIR__ . '/inc/header.php';

$val = static fn(string $k): string => e($old[$k] ?? '');
$err = static fn(string $k): string => isset($errors[$k]) ? '<span class="ferr" id="e-' . $k . '">' . e($errors[$k]) . '</span>' : '<span class="ferr" id="e-' . $k . '"></span>';
$cls = static fn(string $k): string => isset($errors[$k]) ? ' class="bad"' : '';

$cards = [
    ['address', 'Manzil', '<path d="M12 21s7-6 7-12a7 7 0 10-14 0c0 6 7 12 7 12z"/><circle cx="12" cy="9" r="2.5"/>'],
    ['phone', 'Telefon', '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 005 5L15 13l5 2v4a2 2 0 01-2 2A16 16 0 013 6a2 2 0 012-2z"/>'],
    ['email', 'Elektron pochta', '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>'],
    ['work_hours', 'Ish vaqti', '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>'],
];
?>
<section class="ph"><div><div class="fi" style="--d:0"><div class="crumb"><a href="index.php">Bosh sahifa</a> / Aloqa</div><div class="eyebrow">Kompyuter injiniringi yo‘nalishi</div></div>
<div class="fi" style="--d:1"><h2>Aloqa</h2></div><div class="fi" style="--d:2"><p>Universitet filiali va mas’ul bo‘lim bilan bog‘lanish.</p></div></div>
</section>
<div class="wrap">
 <div class="blk">
  <div class="split">
   <div>
    <h3 class="sec st">Biz bilan bog‘laning</h3>
    <div class="grid" style="grid-template-columns:1fr">
<?php foreach ($cards as [$key, $label, $icon]): ?>
     <div class="card tile"><span class="ib"><svg viewBox="0 0 24 24"><?= $icon ?></svg></span><div><h4><?= e($label) ?></h4><p><?= e($settings[$key]) ?: '—' ?></p></div></div>
<?php endforeach; ?>
    </div>
   </div>
   <div class="pic" style="--pos:50% 35%" role="img" aria-label="Universitet binosi"></div>
  </div>
 </div>

 <div class="blk" id="forma">
  <h3 class="sec st">Murojaat yuborish</h3>
<?php foreach (flashes() as $f): ?>
  <div class="alert <?= $f['type'] === 'ok' ? 'ok' : 'err' ?>" role="<?= $f['type'] === 'ok' ? 'status' : 'alert' ?>"><?= e($f['msg']) ?></div>
<?php endforeach; ?>
  <div class="alert" id="form-status" role="status" hidden></div>
  <form class="form card" id="contact-form" method="post" action="aloqa.php#forma" novalidate>
   <?= Csrf::field() ?>
   <div class="frow">
    <label>Ism-familiya *
     <input type="text" name="full_name" value="<?= $val('full_name') ?>" maxlength="120" required autocomplete="name"<?= $cls('full_name') ?>>
     <?= $err('full_name') ?>
    </label>
    <label>Elektron pochta *
     <input type="email" name="email" value="<?= $val('email') ?>" maxlength="150" required autocomplete="email"<?= $cls('email') ?>>
     <?= $err('email') ?>
    </label>
   </div>
   <div class="frow">
    <label>Telefon (ixtiyoriy)
     <input type="tel" name="phone" value="<?= $val('phone') ?>" maxlength="25" placeholder="+998 90 123 45 67" autocomplete="tel"<?= $cls('phone') ?>>
     <?= $err('phone') ?>
    </label>
    <label>Mavzu *
     <input type="text" name="subject" value="<?= $val('subject') ?>" maxlength="150" required<?= $cls('subject') ?>>
     <?= $err('subject') ?>
    </label>
   </div>
   <label>Xabar * <small class="cnt"><span id="msg-count">0</span>/3000</small>
    <textarea name="message" rows="6" maxlength="3000" required<?= $cls('message') ?>><?= $val('message') ?></textarea>
    <?= $err('message') ?>
   </label>
   <div class="hp" aria-hidden="true"><label>Bu maydonni bo‘sh qoldiring <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
   <button class="btn p" type="submit">Yuborish →</button>
  </form>
 </div>
</div>
<?php require __DIR__ . '/inc/footer.php'; ?>
