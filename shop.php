<?php
require 'init.php';
$title = 'Магазин';
$items = $db->query('SELECT id, title, category, brief, price FROM products ORDER BY id');
require 'header.php';
?>
<h1>Магазин</h1>
<table class="catalog">
  <thead><tr><th>Товар</th><th>Описание</th><th>Цена</th></tr></thead>
  <tbody>
    <?php foreach ($items as $p): ?>
    <tr>
      <td>
        <a class="item" href="product.php?id=<?=$p['id']?>">
          <img src="assets/<?=$p['id']?>.webp" alt="">
          <span><?=h($p['title'])?><small><?=h($p['category'])?></small></span>
        </a>
      </td>
      <td><?=h($p['brief'])?></td>
      <td><b><?=price($p['price'])?></b><a href="product.php?id=<?=$p['id']?>">Подробнее</a></td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php require 'footer.php'; ?>
