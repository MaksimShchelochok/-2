<?php if (!isset($db)) exit; ?>
<!doctype html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?=h($title)?> — Кофейный дневник</title>
  <link rel="icon" href="assets/logo.svg">
  <link rel="stylesheet" href="assets/style.css">
  <script defer src="assets/script.js"></script>
</head>
<body>
<header>
  <div class="wrap top">
    <a class="brand" href="index.php"><img src="assets/logo.svg" alt="">Кофейный дневник</a>
    <nav aria-label="Главное меню">
      <a href="index.php" <?=$page === 'index.php' ? 'aria-current="page"' : ''?>>Главная</a>
      <a href="shop.php" <?=in_array($page, ['shop.php', 'product.php']) ? 'aria-current="page"' : ''?>>Магазин</a>
      <a href="methods.php" <?=$page === 'methods.php' ? 'aria-current="page"' : ''?>>Заваривание</a>
      <a href="index.php#story">О магазине</a>
      <a href="#contacts">Контакты</a>
    </nav>
    <div class="account">
      <?php if ($userId): ?>
        <a class="bag" href="list.php" aria-label="Список покупок" title="Список покупок">
          <svg viewBox="0 0 24 24"><path d="M4 7h16l1 14H3L4 7Zm4 2V6a4 4 0 1 1 8 0v3"/></svg>
        </a>
        <details>
          <summary class="outline"><?=h($_SESSION['login'])?> ▾</summary>
          <div class="dropdown">
            <a href="list.php">Список покупок</a>
            <a href="feedback.php">Обратная связь</a>
            <form method="post"><?php token(); ?><button name="action" value="logout">Выйти</button></form>
          </div>
        </details>
      <?php else: ?>
        <a class="outline" href="login.php"><svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 7 0 0 1 16 0"/></svg>Войти</a>
      <?php endif; ?>
    </div>
  </div>
</header>
<main class="wrap">
