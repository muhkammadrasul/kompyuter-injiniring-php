<?php
declare(strict_types=1);

require dirname(__DIR__) . '/inc/bootstrap.php';

use App\Auth;
use App\Csrf;
use App\News;
use App\Uploader;
use App\Validator;

Auth::requireLogin();
$model = new News();
$errors = [];
$action = (string)($_GET['action'] ?? 'list');
$id = (int)($_GET['id'] ?? 0);
$form = [];

if (is_post()) {
    Csrf::guard();
    $do = (string)($_POST['do'] ?? '');

    if ($do === 'delete') {
        $item = $model->find((int)($_POST['id'] ?? 0), false);
        if ($item && $model->delete((int)$item['id'])) {
            Uploader::remove($item['image']);
            flash('ok', 'Yangilik o‘chirildi.');
        } else {
            flash('err', 'Yangilik topilmadi.');
        }
        redirect('news.php');
    }

    if ($do === 'save') {
        $id = (int)($_POST['id'] ?? 0);
        $existing = $id ? $model->find($id, false) : null;
        if ($id && !$existing) {
            flash('err', 'Yangilik topilmadi.');
            redirect('news.php');
        }

        $v = new Validator($_POST);
        $v->required('title', 'Sarlavha')->min('title', 'Sarlavha', 5)->max('title', 'Sarlavha', 200)
          ->required('summary', 'Qisqacha mazmun')->max('summary', 'Qisqacha mazmun', 300)
          ->required('body', 'Matn')->min('body', 'Matn', 20)->max('body', 'Matn', 20000)
          ->in('category', 'Kategoriya', array_keys(News::CATEGORIES))
          ->required('published_at', 'Sana')->date('published_at', 'Sana');

        $image = $existing['image'] ?? null;
        $newImage = null;
        if ($v->passes()) {
            try {
                $newImage = Uploader::save($_FILES['image'] ?? [], 'image', 'news');
            } catch (RuntimeException $e) {
                $v->fail('image', $e->getMessage());
            }
        }

        if ($v->passes()) {
            $data = [
                'title' => $v->value('title'), 'summary' => $v->value('summary'), 'body' => $v->value('body'),
                'category' => $v->value('category'), 'published_at' => $v->value('published_at'),
                'is_published' => isset($_POST['is_published']) ? 1 : 0, 'image' => $image,
            ];
            if ($newImage) {
                $data['image'] = $newImage['path'];
            } elseif (isset($_POST['remove_image'])) {
                $data['image'] = null;
            }
            try {
                if ($existing) {
                    $model->update($id, $data);
                } else {
                    $model->create($data);
                }
            } catch (Throwable $e) {
                Uploader::remove($newImage['path'] ?? null); // bazaga yozilmadi — yangi fayl qolmasin
                throw $e;
            }
            if ($data['image'] !== $image) {
                Uploader::remove($image); // eski fayl faqat muvaffaqiyatli yozuvdan keyin o'chadi
            }
            flash('ok', $existing ? 'Yangilik saqlandi.' : 'Yangilik qo‘shildi.');
            redirect('news.php');
        }
        $errors = $v->errors();
        $form = $_POST;
        $action = $id ? 'edit' : 'new';
        $form['image'] = $existing['image'] ?? null;
    }
}

$adminTitle = 'Yangiliklar';
$adminActive = 'news';

if (in_array($action, ['new', 'edit'], true)) {
    if ($action === 'edit' && !$form) {
        $form = $model->find($id, false);
        if (!$form) {
            flash('err', 'Yangilik topilmadi.');
            redirect('news.php');
        }
    }
    $form += ['title' => '', 'summary' => '', 'body' => '', 'category' => 'yangilik', 'published_at' => date('Y-m-d'), 'is_published' => 1, 'image' => null];
    $adminTitle = $action === 'edit' ? 'Yangilikni tahrirlash' : 'Yangi yangilik';
    require dirname(__DIR__) . '/inc/admin_header.php';
    ?>
<form class="aform card" method="post" action="news.php" enctype="multipart/form-data" novalidate>
 <?= Csrf::field() ?>
 <input type="hidden" name="do" value="save">
 <input type="hidden" name="id" value="<?= $action === 'edit' ? (int)$id : 0 ?>">
 <label>Sarlavha *<input type="text" name="title" value="<?= e($form['title']) ?>" maxlength="200" required><?= ferr($errors, 'title') ?></label>
 <label>Qisqacha mazmun * (300 belgigacha)<textarea name="summary" rows="2" maxlength="300" required><?= e($form['summary']) ?></textarea><?= ferr($errors, 'summary') ?></label>
 <label>To‘liq matn * (paragraflar bo‘sh qator bilan ajratiladi)<textarea name="body" rows="10" required><?= e($form['body']) ?></textarea><?= ferr($errors, 'body') ?></label>
 <div class="frow">
  <label>Kategoriya
   <select name="category"><?php foreach (News::CATEGORIES as $k => $l): ?><option value="<?= e($k) ?>"<?= $form['category'] === $k ? ' selected' : '' ?>><?= e($l) ?></option><?php endforeach; ?></select><?= ferr($errors, 'category') ?>
  </label>
  <label>Sana *<input type="date" name="published_at" value="<?= e($form['published_at']) ?>" required><?= ferr($errors, 'published_at') ?></label>
 </div>
 <label>Rasm (JPG, PNG, WEBP — 5 MB gacha)<input type="file" name="image" accept="image/jpeg,image/png,image/webp"><?= ferr($errors, 'image') ?></label>
<?php if (!empty($form['image'])): ?>
 <p class="muted">Joriy rasm: <img src="../uploads/<?= e($form['image']) ?>" alt="" class="thumb"> <label class="chk"><input type="checkbox" name="remove_image" value="1"> rasmni olib tashlash</label></p>
<?php endif; ?>
 <label class="chk"><input type="checkbox" name="is_published" value="1"<?= !empty($form['is_published']) ? ' checked' : '' ?>> Saytda e’lon qilish</label>
 <div class="acts"><button class="btn p" type="submit">Saqlash</button> <a class="btn" href="news.php">Bekor qilish</a></div>
</form>
<?php
    require dirname(__DIR__) . '/inc/admin_footer.php';
    exit;
}

$q = mb_substr(trim((string)($_GET['q'] ?? '')), 0, 100);
$page = max(1, (int)($_GET['page'] ?? 1));
$r = $model->paginate($q, '', $page, 15, false);
require dirname(__DIR__) . '/inc/admin_header.php';
?>
<div class="bar2">
 <form method="get" action="news.php" class="inline"><input type="search" name="q" value="<?= e($q) ?>" placeholder="Qidirish…"> <button class="btn" type="submit">Qidirish</button></form>
 <a class="btn p" href="news.php?action=new">+ Yangi yangilik</a>
</div>
<table class="dt">
 <thead><tr><th>Sarlavha</th><th>Kategoriya</th><th>Sana</th><th>Holat</th><th></th></tr></thead>
 <tbody>
<?php foreach ($r['items'] as $n): ?>
  <tr>
   <td><?= e($n['title']) ?></td>
   <td><?= e(News::CATEGORIES[$n['category']] ?? '') ?></td>
   <td><?= e($n['published_at']) ?></td>
   <td><span class="pill <?= $n['is_published'] ? 'ok' : 'off' ?>"><?= $n['is_published'] ? 'E’lon qilingan' : 'Qoralama' ?></span></td>
   <td class="acts">
    <a class="btn sm" href="news.php?action=edit&amp;id=<?= (int)$n['id'] ?>">Tahrirlash</a>
    <form method="post" action="news.php" class="inline" data-confirm="Yangilik o‘chirilsinmi? Bu amalni qaytarib bo‘lmaydi.">
     <?= Csrf::field() ?><input type="hidden" name="do" value="delete"><input type="hidden" name="id" value="<?= (int)$n['id'] ?>">
     <button class="btn sm danger" type="submit">O‘chirish</button>
    </form>
   </td>
  </tr>
<?php endforeach; ?>
<?php if (!$r['items']): ?><tr><td colspan="5" class="muted">Yangiliklar yo‘q.</td></tr><?php endif; ?>
 </tbody>
</table>
<?= pagination($r['page'], $r['pages']) ?>
<?php require dirname(__DIR__) . '/inc/admin_footer.php'; ?>
