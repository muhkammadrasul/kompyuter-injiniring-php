<?php
declare(strict_types=1);

require dirname(__DIR__) . '/inc/bootstrap.php';

use App\Auth;
use App\Csrf;

if (is_post()) {
    Csrf::guard(); // chiqish ham POST + CSRF bilan (begona saytdan majburan chiqarib yuborishning oldini oladi)
    Auth::logout();
}
redirect('login.php');
