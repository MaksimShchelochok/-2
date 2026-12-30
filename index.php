<?php
require 'init.php';
$title = 'Кофе и аксессуары';
$featured = $db->query('SELECT * FROM products WHERE id IN (1,2,3,7) ORDER BY id')->fetchAll();
$labels = [1=>'Арабика · 250 г',2=>'Для заваривания · 600 мл',3=>'Медь · 200 мл'];
$intro = [1=>'Кофе средней обжарки с нотами молочного шоколада и фундука.',
          2=>'Две чашки мягкого кофе за четыре минуты. Нужны только зёрна и горячая вода.',
          3=>'Для густого кофе с пышной пенкой. Выбирайте самый тонкий помол.'];
require 'header.php';
?>
<section class="hero" aria-label="Подборка магазина" aria-roledescription="Карусель">
  <?php foreach (array_slice($featured,0,3) as $i=>$p): $id=$p['id']; ?>
  <article class="slide s<?=$id?>" <?=$i ? 'hidden' : ''?>>
    <img class="banner" src="assets/hero<?=$id?>.webp" alt="<?=h($p['title'])?>">
    <div class="copy">
      <span class="eyebrow"><?=h($labels[$id])?></span>
      <h2><?=h($p['title'])?></h2>
      <p><?=h($intro[$id])?></p>
      <div class="row"><a class="btn" href="product.php?id=<?=$id?>">О товаре</a><b><?=price($p['price'])?></b></div>
    </div>
  </article>
  <?php endforeach; ?>
  <div class="controls">
    <button id="prev" aria-label="Предыдущий слайд"><svg viewBox="0 0 24 24"><path d="m15 6-6 6 6 6"/></svg></button>
    <div class="dots">
      <?php for ($i=0; $i<3; $i++): ?><button aria-label="Слайд <?=$i+1?>" aria-pressed="<?=$i===0?'true':'false'?>"></button><?php endfor; ?>
    </div>
    <button id="next" aria-label="Следующий слайд"><svg viewBox="0 0 24 24"><path d="m9 6 6 6-6 6"/></svg></button>
    <button id="pause" aria-label="Остановить показ">Ⅱ</button>
  </div>
</section>
<section id="popular">
  <div class="section-title"><h1>Популярное</h1><a href="shop.php">Весь каталог</a></div>
  <div class="cards">
    <?php foreach ($featured as $item): ?>
      <a class="card" href="product.php?id=<?=$item['id']?>">
        <div class="photo"><img src="assets/<?=$item['id']?>.webp" alt=""></div>
        <small><?=h($item['category'])?></small>
        <div><h2><?=h($item['title'])?></h2><b><?=price($item['price'])?></b></div>
      </a>
    <?php endforeach; ?>
  </div>
</section>
<section class="story" id="story">
  <h2>О магазине</h2>
  <div>
    <p>«Кофейный дневник» вырос из записей о домашнем кофе. Я менял помол, время и пропорции, а после каждой чашки записывал, что получилось. Любимые зёрна и инструменты для заваривания собрал в этом магазине.</p>
    <p>Здесь можно выбрать кофе в зёрнах, посуду и аксессуары. В разделе «Заваривание» я сравнил три способа приготовления и указал, какой помол подойдёт для каждого из них.</p>
    <a href="methods.php">Сравнить способы заварки</a>
  </div>
</section>
<?php require 'footer.php'; ?>
