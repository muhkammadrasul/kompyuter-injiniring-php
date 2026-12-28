<?php
declare(strict_types=1);

require dirname(__DIR__) . '/inc/bootstrap.php';

use App\Auth;
use App\Csrf;
use App\Resource;
use App\Uploader;
use App\Validator;

Auth::requireLogin();
$model = new Resource();
$errors = [];
$action = (string)($_GET['action'] ?? 'list');
$id = (int)($_GET['id'] ?? 0);
$form = [];

if (is_post()) {
    Csrf::guard();
    $do = (string)($_POST['do'] ?? '');

    if ($do === 'delete') {
        $item = $model->find((int)($_POST['id'] ?? 0));
        if ($item && $model->delete((int)$item['id'])) {
            Uploader::remove($item['file_path']);
            flash('ok', 'Resurs o‘chirildi.');
        } else {
            flash('err', 'Resurs topilmadi.');
        }
        redirect('resources.php');
    }

    if ($do === 'save') {
        $id = (int)($_POST['id'] ?? 0);
        $existing = $id ? $model->find($id) : null;
        if ($id && !$existing) {
            flash('err', 'Resurs topilmadi.');
            redirect('resources.php');
        }

        $v = new Validator($_POST);
        $v->in('type', 'Tur', array_keys(Resource::TYPES))
          ->required('title', 'Nomi')->min('title', 'Nomi', 3)->max('title', 'Nomi', 160)
          ->max('description', 'Tavsif', 300)
          ->url('url', 'Havola')->max('url', 'Havola', 500)
          ->intRange('sort_order', 'Tartib raqami', 0, 9999);

        $newFile = null;
        if ($v->passes()) {
            try {
                $newFile = Uploader::save($_FILES['file'] ?? [], 'file', 'resources');
            } catch (RuntimeException $e) {
                $v->fail('file', $e->getMessage());
            }
        }
        // Havola ham, fayl ham bo'lmasa, resurs "ochilmaydi" — shuni oldini olamiz.
        $keepFile = $existing && !empty($existing['file_path']) && !isset($_POST['remove_file']);
        if ($v->passes() && $v->value('url') === '' && !$newFile && !$keepFile) {
            $v->fail('url', 'Havola kiriting yoki fayl biriktiring.');
        }

        if ($v->passes()) {
            $data = [
                'type' => $v->value('type'), 'title' => $v->value('title'), 'description' => $v->value('description'),
                'url' => $v->value('url'), 'sort_order' => (int)$v->value('sort_order'),
                'is_active' => isset($_POST['is_active']) ? 1 : 0,
                'file_path' => $existing['file_path'] ?? null, 'file_name' => $existing['file_name'] ?? null,
                'file_size' => $existing['file_size'] ?? null,
            ];
            $oldPath = $data['file_path'];
            if ($newFile) {
                [$data['file_path'], $data['file_name'], $data['file_size']] = [$newFile['path'], $newFile['name'], $newFile['size']];
            } elseif ($existing && !$keepFile) {
                [$data['file_path'], $data['file_name'], $data['file_size']] = [null, null, null];
            }
            try {
                if ($existing) {
                    $model->update($id, $data);
                } else {
                    $model->create($data);
                }
            } catch (Throwable $e) {
                Uploader::remove($newFile['path'] ?? null); // bazaga yozilmadi — yangi fayl qolmasin
                throw $e;
            }
            if ($data['file_path'] !== $oldPath) {
                Uploader::remove($oldPath); // eski fayl faqat muvaffaqiyatli yozuvdan keyin o'chadi
            }
            flash('ok', $existing ? 'Resurs saqlandi.' : 'Resurs qo‘shildi.');
            redirect('resources.php');
        }
        // Xato bo'lsa: yangi yuklangan, lekin saqlanmagan faylni tozalash
        if ($newFile) {
            Uploader::remove($newFile['path']);
        }
        $errors = $v->errors();
        $form = $_POST;
        $form['file_name'] = $existing['file_name'] ?? null;
        $action = $id ? 'edit' : 'new';
    }
}

$adminTitle = 'Resurslar';
$adminActive = 'resources';

if (in_array($action, ['new', 'edit'], true)) {
    if ($action === 'edit' && !$form) {
        $form = $model->find($id);
        if (!$form) {
            flash('err', 'Resurs topilmadi.');
            redirect('resources.php');
        }
    }
    $form += ['type' => 'online', 'title' => '', 'description' => '', 'url' => '', 'sort_order' => 0, 'is_active' => 1, 'file_name' => null];
    $adminTitle = $action === 'edit' ? 'Resursni tahrirlash' : 'Yangi resurs';
    require dirname(__DIR__) . '/inc/admin_header.php';
    ?>
<form class="aform card" method="post" action="resources.php" enctype="multipart/form-data" novalidate>
 <?= Csrf::field() ?>
 <input type="hidden" name="do" value="save">
 <input type="hidden" name="id" value="<?= $action === 'edit' ? (int)$id : 0 ?>">
 <div class="frow">
  <label>Tur *
   <select name="type"><?php foreach (Resource::TYPES as $k => $l): ?><option value="<?= e($k) ?>"<?= $form['type'] === $k ? ' selected' : '' ?>><?= e($l) ?></option><?php endforeach; ?></select><?= ferr($errors, 'type') ?>
  </label>
  <label>Tartib raqami<input type="number" name="sort_order" value="<?= e((string)$form['sort_order']) ?>" min="0" max="9999"><?= ferr($errors, 'sort_order') ?></label>
 </div>
 <label>Nomi *<input type="text" name="title" value="<?= e($form['title']) ?>" maxlength="160" required><?= ferr($errors, 'title') ?></label>
 <label>Tavsif (300 belgigacha)<textarea name="description" rows="2" maxlength="300"><?= e($form['description']) ?></textarea><?= ferr($errors, 'description') ?></label>
 <label>Havola (https://… yoki ichki sahifa, masalan oquv.php)<input type="text" name="url" value="<?= e((string)$form['url']) ?>" maxlength="500"><?= ferr($errors, 'url') ?></label>
 <label>Yoki fayl yuklash (PDF, Word, PowerPoint, Excel, ZIP, TXT — 20 MB gacha)<input type="file" name="file"><?= ferr($errors, 'file') ?></label>
<?php if (!empty($form['file_name'])): ?>
 <p class="muted">Joriy fayl: <b><?= e($form['file_name']) ?></b> <label class="chk"><input type="checkbox" name="remove_file" value="1"> faylni olib tashlash</label></p>
<?php endif; ?>
 <label class="chk"><input type="checkbox" name="is_active" value="1"<?= !empty($form['is_active']) ? ' checked' : '' ?>> Saytda ko‘rsatish</label>
 <div class="acts"><button class="btn p" type="submit">Saqlash</button> <a class="btn" href="resources.php">Bekor qilish</a></div>
</form>
<?php
    require dirname(__DIR__) . '/inc/admin_footer.php';
    exit;
}

$items = $model->all((string)($_GET['type'] ?? ''));
require dirname(__DIR__) . '/inc/admin_header.php';
?>
<div class="bar2">
 <form method="get" action="resources.php" class="inline">
  <select name="type" onchange="this.form.submit()"><option value="">Barcha turlar</option><?php foreach (Resource::TYPES as $k => $l): ?><option value="<?= e($k) ?>"<?= ($_GET['type'] ?? '') === $k ? ' selected' : '' ?>><?= e($l) ?></option><?php endforeach; ?></select>
 </form>
 <a class="btn p" href="resources.php?action=new">+ Yangi resurs</a>
</div>
<table class="dt">
 <thead><tr><th>Nomi</th><th>Tur</th><th>Manba</th><th>Yuklashlar</th><th>Holat</th><th></th></tr></thead>
 <tbody>
<?php foreach ($items as $r): ?>
  <tr>
   <td><?= e($r['title']) ?></td>
   <td><?= e(Resource::TYPES[$r['type']] ?? '') ?></td>
   <td><?= $r['file_path'] ? 'Fayl: ' . e((string)$r['file_name']) . ' (' . e(fmt_bytes((int)$r['file_size'])) . ')' : e(truncate((string)$r['url'], 40)) ?></td>
   <td><?= (int)$r['downloads'] ?></td>
   <td><span class="pill <?= $r['is_active'] ? 'ok' : 'off' ?>"><?= $r['is_active'] ? 'Faol' : 'Yashirin' ?></span></td>
   <td class="acts">
    <a class="btn sm" href="resources.php?action=edit&amp;id=<?= (int)$r['id'] ?>">Tahrirlash</a>
    <form method="post" action="resources.php" class="inline" data-confirm="Resurs o‘chirilsinmi? Biriktirilgan fayl ham o‘chadi.">
     <?= Csrf::field() ?><input type="hidden" name="do" value="delete"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
     <button class="btn sm danger" type="submit">O‘chirish</button>
    </form>
   </td>
  </tr>
<?php endforeach; ?>
<?php if (!$items): ?><tr><td colspan="6" class="muted">Resurslar yo‘q.</td></tr><?php endif; ?>
 </tbody>
</table>
<?php require dirname(__DIR__) . '/inc/admin_footer.php'; ?>
