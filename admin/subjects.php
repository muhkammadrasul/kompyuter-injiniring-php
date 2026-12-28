<?php
declare(strict_types=1);

require dirname(__DIR__) . '/inc/bootstrap.php';

use App\Auth;
use App\Csrf;
use App\Subject;
use App\Validator;

Auth::requireLogin();
$model = new Subject();
$errors = [];
$action = (string)($_GET['action'] ?? 'list');
$id = (int)($_GET['id'] ?? 0);
$form = [];

if (is_post()) {
    Csrf::guard();
    $do = (string)($_POST['do'] ?? '');

    if ($do === 'delete') {
        if ($model->delete((int)($_POST['id'] ?? 0))) {
            flash('ok', 'Fan o‘chirildi.');
        } else {
            flash('err', 'Fan topilmadi.');
        }
        redirect('subjects.php');
    }

    if ($do === 'save') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id && !$model->find($id)) {
            flash('err', 'Fan topilmadi.');
            redirect('subjects.php');
        }
        $v = new Validator($_POST);
        $v->intRange('semester', 'Semestr', 1, 8)
          ->required('code', 'Kod')->max('code', 'Kod', 20)
          ->required('name', 'Fan nomi')->min('name', 'Fan nomi', 3)->max('name', 'Fan nomi', 160)
          ->in('kind', 'Turi', array_keys(Subject::KINDS))
          ->intRange('lecture_hours', 'Ma’ruza soati', 0, 500)
          ->intRange('practice_hours', 'Amaliy soat', 0, 500)
          ->intRange('self_hours', 'Mustaqil soat', 0, 500)
          ->intRange('credits', 'Kredit', 0, 60)
          ->intRange('sort_order', 'Tartib raqami', 0, 999);
        if ($v->passes()) {
            $data = [
                'semester' => (int)$v->value('semester'), 'code' => $v->value('code'), 'name' => $v->value('name'),
                'kind' => $v->value('kind'), 'lecture_hours' => (int)$v->value('lecture_hours'),
                'practice_hours' => (int)$v->value('practice_hours'), 'self_hours' => (int)$v->value('self_hours'),
                'credits' => (int)$v->value('credits'), 'sort_order' => (int)$v->value('sort_order'),
            ];
            if ($id) {
                $model->update($id, $data);
                flash('ok', 'Fan saqlandi.');
            } else {
                $model->create($data);
                flash('ok', 'Fan qo‘shildi.');
            }
            redirect('subjects.php?sem=' . $data['semester']);
        }
        $errors = $v->errors();
        $form = $_POST;
        $action = $id ? 'edit' : 'new';
    }
}

$adminTitle = 'O‘quv reja';
$adminActive = 'subjects';

if (in_array($action, ['new', 'edit'], true)) {
    if ($action === 'edit' && !$form) {
        $form = $model->find($id);
        if (!$form) {
            flash('err', 'Fan topilmadi.');
            redirect('subjects.php');
        }
    }
    $form += ['semester' => (int)($_GET['sem'] ?? 1), 'code' => '', 'name' => '', 'kind' => 'majburiy', 'lecture_hours' => 30, 'practice_hours' => 30, 'self_hours' => 60, 'credits' => 4, 'sort_order' => 0];
    $adminTitle = $action === 'edit' ? 'Fanni tahrirlash' : 'Yangi fan';
    require dirname(__DIR__) . '/inc/admin_header.php';
    $num = static function (string $name, string $label, int $min, int $max) use ($form, $errors): string {
        return '<label>' . e($label) . '<input type="number" name="' . $name . '" value="' . e((string)$form[$name]) . '" min="' . $min . '" max="' . $max . '" required>' . ferr($errors, $name) . '</label>';
    };
    ?>
<form class="aform card" method="post" action="subjects.php" novalidate>
 <?= Csrf::field() ?>
 <input type="hidden" name="do" value="save">
 <input type="hidden" name="id" value="<?= $action === 'edit' ? (int)$id : 0 ?>">
 <div class="frow">
  <?= $num('semester', 'Semestr (1–8) *', 1, 8) ?>
  <label>Kod *<input type="text" name="code" value="<?= e((string)$form['code']) ?>" maxlength="20" required><?= ferr($errors, 'code') ?></label>
 </div>
 <label>Fan nomi *<input type="text" name="name" value="<?= e((string)$form['name']) ?>" maxlength="160" required><?= ferr($errors, 'name') ?></label>
 <label>Turi
  <select name="kind"><?php foreach (Subject::KINDS as $k => $l): ?><option value="<?= e($k) ?>"<?= $form['kind'] === $k ? ' selected' : '' ?>><?= e($l) ?></option><?php endforeach; ?></select><?= ferr($errors, 'kind') ?>
 </label>
 <div class="frow3">
  <?= $num('lecture_hours', 'Ma’ruza (soat)', 0, 500) ?>
  <?= $num('practice_hours', 'Amaliy (soat)', 0, 500) ?>
  <?= $num('self_hours', 'Mustaqil (soat)', 0, 500) ?>
 </div>
 <div class="frow">
  <?= $num('credits', 'Kredit', 0, 60) ?>
  <?= $num('sort_order', 'Tartib raqami', 0, 999) ?>
 </div>
 <div class="acts"><button class="btn p" type="submit">Saqlash</button> <a class="btn" href="subjects.php">Bekor qilish</a></div>
</form>
<?php
    require dirname(__DIR__) . '/inc/admin_footer.php';
    exit;
}

$sem = (int)($_GET['sem'] ?? 0);
$items = $model->all($sem);
require dirname(__DIR__) . '/inc/admin_header.php';
?>
<div class="bar2">
 <form method="get" action="subjects.php" class="inline">
  <select name="sem" onchange="this.form.submit()"><option value="0">Barcha semestrlar</option><?php for ($i = 1; $i <= 8; $i++): ?><option value="<?= $i ?>"<?= $sem === $i ? ' selected' : '' ?>><?= $i ?>-semestr</option><?php endfor; ?></select>
 </form>
 <a class="btn p" href="subjects.php?action=new&amp;sem=<?= max(1, $sem) ?>">+ Yangi fan</a>
</div>
<table class="dt">
 <thead><tr><th>Sem.</th><th>Kod</th><th>Fan nomi</th><th>Turi</th><th>Ma’ruza</th><th>Amaliy</th><th>Mustaqil</th><th>Jami</th><th>Kredit</th><th></th></tr></thead>
 <tbody>
<?php foreach ($items as $s): ?>
  <tr>
   <td><?= (int)$s['semester'] ?></td><td><?= e($s['code']) ?></td><td><?= e($s['name']) ?></td><td><?= e(Subject::KINDS[$s['kind']]) ?></td>
   <td><?= (int)$s['lecture_hours'] ?></td><td><?= (int)$s['practice_hours'] ?></td><td><?= (int)$s['self_hours'] ?></td><td><?= (int)$s['total_hours'] ?></td><td><?= (int)$s['credits'] ?></td>
   <td class="acts">
    <a class="btn sm" href="subjects.php?action=edit&amp;id=<?= (int)$s['id'] ?>">Tahrirlash</a>
    <form method="post" action="subjects.php" class="inline" data-confirm="Fan o‘chirilsinmi?">
     <?= Csrf::field() ?><input type="hidden" name="do" value="delete"><input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
     <button class="btn sm danger" type="submit">O‘chirish</button>
    </form>
   </td>
  </tr>
<?php endforeach; ?>
<?php if (!$items): ?><tr><td colspan="10" class="muted">Fanlar yo‘q.</td></tr><?php endif; ?>
 </tbody>
</table>
<?php require dirname(__DIR__) . '/inc/admin_footer.php'; ?>
