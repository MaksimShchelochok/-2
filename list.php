<?php
require 'init.php';
requireUser();
$title = 'Список покупок';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)field('product');
    if (field('action') === 'add') {
        $add = $db->prepare('INSERT OR IGNORE INTO purchases (user_id, product_id)
                             SELECT ?, id FROM products WHERE id = ? AND stock > 0');
        $add->execute([$userId, $id]);
    }
    if (field('action') === 'remove') {
        $remove = $db->prepare('DELETE FROM purchases WHERE user_id = ? AND product_id = ?');
        $remove->execute([$userId, $id]);
    }
    redirectTo('list.php');
}

$query = $db->prepare('SELECT p.id, p.title, p.price FROM products p
                       JOIN purchases s ON p.id = s.product_id WHERE s.user_id = ? ORDER BY p.id');
$query->execute([$userId]);
$items = $query->fetchAll();
require 'header.php';
?>
<h1>Список покупок</h1>
<?php if (!$items): ?>
  <p>Список пока пуст. Откройте товар в магазине и нажмите «В список покупок».</p>
<?php endif; ?>
<?php foreach ($items as $p): ?>
  <div class="line">
    <a class="item" href="product.php?id=<?=$p['id']?>">
      <img src="assets/<?=$p['id']?>.webp" alt=""><?=h($p['title'])?>
    </a>
    <b><?=price($p['price'])?></b>
    <form method="post">
      <?php token(); ?>
      <input type="hidden" name="product" value="<?=$p['id']?>">
      <button class="delete" name="action" value="remove">Убрать</button>
    </form>
  </div>
<?php endforeach; ?>
<div class="row"><a class="btn" href="shop.php">В магазин</a><a href="feedback.php">Обратная связь</a></div>
<?php require 'footer.php'; ?>
