<?php
/**
 * Umumiy sarlavha. Sahifa o'zgaruvchilari: $pageTitle (matn), $active (menyu kaliti).
 */
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

$pageTitle ??= 'Kompyuter injiniringi';
$active ??= '';
$suffix = ' – Qo‘qon universiteti Andijon filiali';
$title = $active === 'index' ? 'Kompyuter injiniringi' . $suffix : $pageTitle . ' – Kompyuter injiniringi' . $suffix;

$menu = [
    'index'          => ['index.php', 'Bosh sahifa'],
    'yonalish'       => ['yonalish.php', 'Yo‘nalish haqida'],
    'oquv'           => ['oquv.php', 'O‘quv jarayoni'],
    'texnologiyalar' => ['texnologiyalar.php', 'Texnologiyalar'],
    'kasb'           => ['kasb.php', 'Kasbiy imkoniyatlar'],
    'yangiliklar'    => ['yangiliklar.php', 'Yangiliklar'],
    'resurslar'      => ['resurslar.php', 'Foydali resurslar'],
    'aloqa'          => ['aloqa.php', 'Aloqa'],
];
?>
<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= e($title) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>
<header>
 <div class="bar">
  <a class="logo" href="index.php" aria-label="Bosh sahifa">
   <svg viewBox="0 0 44 50" aria-hidden="true"><path d="M22 2 4 8v18c0 11 8 19 18 22 10-3 18-11 18-22V8z" fill="#0d2a5c" stroke="#fff" stroke-width="2"/><path d="M12 18c4-2 7-1 10 1 3-2 6-3 10-1v14c-4-2-7-1-10 1-3-2-6-3-10-1z" fill="#fff"/><path d="M22 19v14" stroke="#0d2a5c" stroke-width="1.5"/></svg>
   <span><b>QO‘QON UNIVERSITETI</b><small>ANDIJON FILIALI</small></span>
  </a>
  <nav id="nav" aria-label="Asosiy menyu"><ul>
<?php foreach ($menu as $key => [$href, $label]): ?>
     <li><a href="<?= e($href) ?>"<?= $key === $active ? ' class="on" aria-current="page"' : '' ?>><?= e($label) ?></a></li>
<?php endforeach; ?>
    </ul></nav>
  <button class="burger" id="bg" aria-label="Menyuni ochish" aria-expanded="false"><span></span><span></span><span></span></button>
 </div>
</header>
<main>
