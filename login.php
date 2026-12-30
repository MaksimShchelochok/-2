<?php
require 'init.php';
if ($userId) redirectTo('list.php');

$register = isset($_GET['register']);
$title = $register ? 'Регистрация' : 'Вход';
$login = strtolower(trim(field('login')));
$password = field('password');
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($register) {
        if (!preg_match('/^[a-z0-9_-]{3,24}$/D', $login)) {
            $error = 'Проверьте длину логина и допустимые символы.';
        } elseif (!preg_match('/^.{6,64}$/uD', $password) || strlen($password) > 72 || strpos($password, chr(0)) !== false) {
            $error = 'Пароль должен содержать от 6 до 64 символов и занимать не больше 72 байт.';
        } else {
            $add = $db->prepare('INSERT OR IGNORE INTO users (login, password_hash) VALUES (?, ?)');
            $add->execute([$login, password_hash($password, PASSWORD_DEFAULT)]);
            if (!$add->rowCount()) $error = 'Этот логин уже занят.';
        }
    }

    // После регистрации сразу входим в созданный аккаунт.
    if (!$error) {
        $query = $db->prepare('SELECT * FROM users WHERE login = ?');
        $query->execute([$login]);
        $user = $query->fetch();
        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION = ['user_id' => $user['id'], 'login' => $login];
            redirectTo('shop.php');
        }
        $error = 'Неверный логин или пароль.';
    }
}
require 'header.php';
?>
<section class="formbox">
  <h1><?=$title?></h1>
  <?php if ($error): ?><p role="alert"><?=h($error)?></p><?php endif; ?>
  <form method="post">
    <?php token(); ?>
    <label>Логин<input required name="login" maxlength="24" autocomplete="username" value="<?=h($login)?>"></label>
    <?php if ($register): ?><small>От 3 до 24 символов. Латинские буквы, цифры, дефис или подчёркивание.</small><?php endif; ?>
    <label>Пароль<input required type="password" name="password" maxlength="64" autocomplete="<?=$register ? 'new-password' : 'current-password'?>"></label>
    <?php if ($register): ?><small>От 6 символов. Для учебного магазина придумайте отдельный пароль.</small><?php endif; ?>
    <button class="btn"><?=$register ? 'Создать аккаунт' : 'Войти'?></button>
  </form>
  <?php if ($register): ?>
    <p>Уже есть аккаунт? <a href="login.php">Войти</a></p>
  <?php else: ?>
    <p>Нет аккаунта? <a href="login.php?register=1">Зарегистрироваться</a></p>
  <?php endif; ?>
</section>
<?php require 'footer.php'; ?>
