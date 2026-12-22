<?php
declare(strict_types=1);

require dirname(__DIR__) . '/inc/bootstrap.php';

use App\Auth;
use App\Inquiry;
use App\News;
use App\Resource;
use App\Subject;

Auth::requireLogin();

$adminTitle = 'Boshqaruv paneli';
$adminActive = 'index';
$byStatus = Auth::isAdmin() ? (new Inquiry())->countByStatus() : null;
require dirname(__DIR__) . '/inc/admin_header.php';
?>
<div class="stats">
 <a class="stat" href="news.php"><b><?= (new News())->count() ?></b><span>yangilik</span></a>
 <a class="stat" href="subjects.php"><b><?= (new Subject())->count() ?></b><span>fan (o‘quv reja)</span></a>
 <a class="stat" href="resources.php"><b><?= (new Resource())->count() ?></b><span>resurs</span></a>
<?php if ($byStatus): ?>
 <a class="stat" href="messages.php?status=new"><b><?= (int)$byStatus['new'] ?></b><span>yangi murojaat</span></a>
<?php endif; ?>
</div>
<p class="muted">Xush kelibsiz, <?= e(Auth::user()['full_name']) ?>. Chap menyudan kerakli bo‘limni tanlang.</p>
<?php require dirname(__DIR__) . '/inc/admin_footer.php'; ?>
