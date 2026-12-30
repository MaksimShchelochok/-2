<?php
require 'init.php';
requireUser();
$title = 'Обратная связь';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject = trim(field('subject'));
    $body = trim(field('body'));
    if (!preg_match('/^.{1,80}$/usD', $subject) || !preg_match('/^.{1,1500}$/usD', $body)) {
        $error = 'Введите тему до 80 символов и сообщение до 1500 символов.';
    } else {
        $add = $db->prepare('INSERT INTO messages (user_id, subject, body) VALUES (?, ?, ?)');
        $add->execute([$userId, $subject, $body]);
        $_SESSION['sent'] = true;
        redirectTo('feedback.php');
    }
}
require 'header.php';
?>
<section class="formbox wide">
  <h1>Обратная связь</h1>
  <p>Задайте вопрос о товаре или оставьте отзыв. Сообщения сохраняются в базе учебного магазина. Не указывайте личные данные.</p>
  <?php if (!empty($_SESSION['sent'])): ?>
    <p role="status">Спасибо! Сообщение сохранено.</p>
    <?php unset($_SESSION['sent']); ?>
  <?php endif; ?>
  <?php if ($error): ?><p role="alert"><?=h($error)?></p><?php endif; ?>
  <form method="post">
    <?php token(); ?>
    <label>Тема<input required name="subject" maxlength="80" value="<?=h(field('subject'))?>"></label>
    <label>Сообщение<textarea required name="body" rows="5" maxlength="1500"><?=h(field('body'))?></textarea></label>
    <button class="btn">Отправить</button>
  </form>
</section>
<?php require 'footer.php'; ?>
