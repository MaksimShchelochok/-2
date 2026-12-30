<?php
require 'init.php';
$id = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT) ?: 0;
$query = $db->prepare('SELECT * FROM products WHERE id = ?');
$query->execute([$id]);
$p = $query->fetch();
if (!$p) http_response_code(404);
$title = $p ? $p['title'] : 'Товар не найден';
require 'header.php';
?>
<p><a href="shop.php">Вернуться в магазин</a></p>
<?php if (!$p): ?>
  <h1>Товар не найден</h1>
<?php else: ?>
<article class="product">
  <div class="photo"><img src="assets/<?=$id?>.webp" alt="<?=h($title)?>"></div>
  <div>
    <h1><?=h($title)?></h1>
    <p><?=h($p['description'])?></p>
    <div class="row"><b><?=price($p['price'])?></b><span>В наличии — <?=$p['stock']?> шт.</span></div>
    <?php if ($userId && $p['stock'] > 0): ?>
      <form method="post" action="list.php">
        <?php token(); ?>
        <input type="hidden" name="product" value="<?=$id?>">
        <button class="btn" name="action" value="add">В список покупок</button>
      </form>
    <?php elseif (!$userId): ?>
      <a class="btn" href="login.php">Войти для добавления в список</a>
    <?php endif; ?>
    <h2>Характеристики</h2>
    <dl>
      <?php foreach (json_decode($p['specs'], true) as $key => $value): ?>
        <div><dt><?=h($key)?></dt><dd><?=h($value)?></dd></div>
      <?php endforeach; ?>
    </dl>
  </div>
</article>
<?php endif; ?>
<?php require 'footer.php'; ?>
