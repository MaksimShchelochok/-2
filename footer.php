</main>
<footer id="contacts">
  <div class="wrap bottom">
    <div><a class="brand" href="index.php"><img src="assets/logo.svg" alt="">Кофейный дневник</a>
         <p>© 2026 Кофейный дневник · Учебный магазин</p></div>
    <div><strong>Контакты</strong><p>hello@coffee-diary.example<br>Москва · Ежедневно с 10 до 20</p></div>
    <div><a href="shop.php">Магазин</a><a href="index.php#story">О магазине</a>
      <?php if (!empty($userId)): ?><a href="feedback.php">Обратная связь</a><?php else: ?><a href="login.php">Войти в аккаунт</a><?php endif; ?>
    </div>
  </div>
</footer>
</body>
</html>
