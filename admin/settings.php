<?php
declare(strict_types=1);

require dirname(__DIR__) . '/inc/bootstrap.php';

use App\Auth;
use App\Csrf;
use App\Setting;
use App\Validator;

Auth::requireAdmin();
$model = new Setting();
$errors = [];
$values = $model->all();

if (is_post()) {
    Csrf::guard();
    $v = new Validator($_POST);
    $v->required('address', 'Manzil')->max('address', 'Manzil', 255)
      ->required('phone', 'Telefon')->phone('phone', 'Telefon')
      ->required('email', 'Elektron pochta')->email('email', 'Elektron pochta')
      ->required('work_hours', 'Ish vaqti')->max('work_hours', 'Ish vaqti', 255);
    $values = array_merge($values, array_map(static fn($x) => is_string($x) ? trim($x) : '', $_POST));
    if ($v->passes()) {
        $model->save($values);
        flash('ok', 'Aloqa ma’lumotlari saqlandi.');
        redirect('settings.php');
    }
    $errors = $v->errors();
}

$adminTitle = 'Sozlamalar — aloqa ma’lumotlari';
$adminActive = 'settings';
require dirname(__DIR__) . '/inc/admin_header.php';
?>
<p class="muted">Bu ma’lumotlar saytdagi “Aloqa” sahifasida ko‘rsatiladi.</p>
<form class="aform card" method="post" action="settings.php" novalidate>
 <?= Csrf::field() ?>
<?php foreach (Setting::FIELDS as $key => $label): ?>
 <label><?= e($label) ?> *<input type="<?= $key === 'email' ? 'email' : 'text' ?>" name="<?= e($key) ?>" value="<?= e($values[$key]) ?>" maxlength="255" required><?= ferr($errors, $key) ?></label>
<?php endforeach; ?>
 <div class="acts"><button class="btn p" type="submit">Saqlash</button></div>
</form>
<?php require dirname(__DIR__) . '/inc/admin_footer.php'; ?>
