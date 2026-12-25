<?php
declare(strict_types=1);

require dirname(__DIR__) . '/inc/bootstrap.php';

use App\Auth;
use App\Csrf;
use App\Inquiry;

Auth::requireAdmin(); // murojaatlar — shaxsiy ma'lumot: faqat "admin" roli
$model = new Inquiry();

if (is_post()) {
    Csrf::guard();
    $do = (string)($_POST['do'] ?? '');
    $id = (int)($_POST['id'] ?? 0);
    if ($do === 'delete') {
        if ($model->delete($id)) {
            flash('ok', 'Murojaat o‘chirildi.');
        } else {
            flash('err', "Murojaat #$id topilmadi — u allaqachon o‘chirilgan bo‘lishi mumkin.");
        }
        redirect('messages.php');
    }
    if ($do === 'status') {
        $status = (string)($_POST['status'] ?? '');
        if (!isset(Inquiry::STATUSES[$status])) {
            flash('err', 'Noto‘g‘ri holat tanlandi.');
        } elseif ($model->setStatus($id, $status)) {
            flash('ok', 'Holat yangilandi.');
        } else {
            flash('err', "Murojaat #$id topilmadi — holat o‘zgartirilmadi.");
            redirect('messages.php');
        }
        redirect('messages.php?action=view&id=' . $id);
    }
    redirect('messages.php');
}

$adminActive = 'messages';
$action = (string)($_GET['action'] ?? 'list');

if ($action === 'view') {
    $m = $model->find((int)($_GET['id'] ?? 0));
    if (!$m) {
        flash('err', 'Murojaat topilmadi.');
        redirect('messages.php');
    }
    if ($m['status'] === 'new') { // ochilganda avtomatik "o'qilgan"
        $model->setStatus((int)$m['id'], 'read');
        $m['status'] = 'read';
    }
    $adminTitle = 'Murojaat #' . (int)$m['id'];
    require dirname(__DIR__) . '/inc/admin_header.php';
    ?>
<div class="card msg">
 <dl>
  <dt>Ism-familiya</dt><dd><?= e($m['full_name']) ?></dd>
  <dt>Elektron pochta</dt><dd><a href="mailto:<?= e($m['email']) ?>"><?= e($m['email']) ?></a></dd>
  <dt>Telefon</dt><dd><?= e($m['phone'] ?: '—') ?></dd>
  <dt>Mavzu</dt><dd><?= e($m['subject']) ?></dd>
  <dt>Yuborilgan</dt><dd><?= e($m['created_at']) ?> · IP: <?= e($m['ip']) ?></dd>
 </dl>
 <div class="body"><?= paragraphs($m['message']) ?></div>
 <div class="acts">
  <form method="post" action="messages.php" class="inline">
   <?= Csrf::field() ?><input type="hidden" name="do" value="status"><input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
   <select name="status"><?php foreach (Inquiry::STATUSES as $k => $l): ?><option value="<?= e($k) ?>"<?= $m['status'] === $k ? ' selected' : '' ?>><?= e($l) ?></option><?php endforeach; ?></select>
   <button class="btn" type="submit">Holatni saqlash</button>
  </form>
  <form method="post" action="messages.php" class="inline" data-confirm="Murojaat o‘chirilsinmi? Bu amalni qaytarib bo‘lmaydi.">
   <?= Csrf::field() ?><input type="hidden" name="do" value="delete"><input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
   <button class="btn danger" type="submit">O‘chirish</button>
  </form>
  <a class="btn" href="messages.php">← Ro‘yxatga</a>
 </div>
</div>
<?php
    require dirname(__DIR__) . '/inc/admin_footer.php';
    exit;
}

$q = mb_substr(trim((string)($_GET['q'] ?? '')), 0, 100);
$status = (string)($_GET['status'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$r = $model->paginate($q, $status, $page, 15);
$adminTitle = 'Murojaatlar';
require dirname(__DIR__) . '/inc/admin_header.php';
?>
<div class="bar2">
 <form method="get" action="messages.php" class="inline">
  <input type="search" name="q" value="<?= e($q) ?>" placeholder="Qidirish…">
  <select name="status"><option value="">Barcha holatlar</option><?php foreach (Inquiry::STATUSES as $k => $l): ?><option value="<?= e($k) ?>"<?= $status === $k ? ' selected' : '' ?>><?= e($l) ?></option><?php endforeach; ?></select>
  <button class="btn" type="submit">Saralash</button>
 </form>
</div>
<table class="dt">
 <thead><tr><th>Sana</th><th>Ism</th><th>Pochta</th><th>Mavzu</th><th>Holat</th><th></th></tr></thead>
 <tbody>
<?php foreach ($r['items'] as $m): ?>
  <tr<?= $m['status'] === 'new' ? ' class="unread"' : '' ?>>
   <td><?= e($m['created_at']) ?></td><td><?= e($m['full_name']) ?></td><td><?= e($m['email']) ?></td><td><?= e(truncate($m['subject'], 50)) ?></td>
   <td><span class="pill <?= e($m['status']) ?>"><?= e(Inquiry::STATUSES[$m['status']]) ?></span></td>
   <td class="acts">
    <a class="btn sm" href="messages.php?action=view&amp;id=<?= (int)$m['id'] ?>">Ochish</a>
    <form method="post" action="messages.php" class="inline" data-confirm="Murojaat o‘chirilsinmi?">
     <?= Csrf::field() ?><input type="hidden" name="do" value="delete"><input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
     <button class="btn sm danger" type="submit">O‘chirish</button>
    </form>
   </td>
  </tr>
<?php endforeach; ?>
<?php if (!$r['items']): ?><tr><td colspan="6" class="muted">Murojaatlar yo‘q.</td></tr><?php endif; ?>
 </tbody>
</table>
<?= pagination($r['page'], $r['pages']) ?>
<?php require dirname(__DIR__) . '/inc/admin_footer.php'; ?>
