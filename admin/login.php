<?php
declare(strict_types=1);

require dirname(__DIR__) . '/inc/bootstrap.php';

use App\Auth;
use App\Csrf;

if (Auth::check()) {
    redirect('index.php');
}

$error = '';
if (is_post()) {
    Csrf::guard();
    $auth = new Auth();
    $ip = client_ip();
    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');

    if ($auth->isLockedOut($ip)) {
        $error = 'Juda ko‘p noto‘g‘ri urinish. 15 daqiqadan so‘ng qayta urinib ko‘ring.';
    } elseif ($auth->attempt($username, $password, $ip)) {
        redirect('index.php');
    } else {
        $error = 'Login yoki parol noto‘g‘ri.';
    }
}
?>
<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Kirish – Admin panel</title>
<link rel="stylesheet" href="admin.css">
</head>
<body class="adm login">
<form class="loginbox" method="post" action="login.php" autocomplete="off">
 <h1>Admin panel</h1>
 <p class="muted">Kompyuter injiniringi veb-sayti</p>
<?php if ($error): ?><div class="alert err" role="alert"><?= e($error) ?></div><?php endif; ?>
 <?= Csrf::field() ?>
 <label>Login <input type="text" name="username" required maxlength="50" autofocus autocomplete="username"></label>
 <label>Parol <input type="password" name="password" required autocomplete="current-password"></label>
 <button class="btn p" type="submit">Kirish</button>
 <p><a href="../index.php">← Saytga qaytish</a></p>
</form>
</body>
</html>
