<?php
define('ADMIN_PUBLIC', true);
require __DIR__ . '/_init.php';

if (admin()) redirect(url('admin/'));
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Нууц үг таах оролдлогоос хамгаалах: 15 минутад 5 оролдлого
    $_SESSION['login_fails'] = array_filter($_SESSION['login_fails'] ?? [], fn($t) => $t > time() - 900);
    if (count($_SESSION['login_fails']) >= 5) {
        $error = 'Хэт олон удаа буруу оролдлоо. 15 минутын дараа дахин оролдоно уу.';
    } else {
        $a = row('SELECT * FROM admins WHERE username = ?', [trim($_POST['username'] ?? '')]);
        if ($a && password_verify((string) ($_POST['password'] ?? ''), $a['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = (int) $a['id'];
            $_SESSION['login_fails'] = [];
            if (password_needs_rehash($a['password_hash'], PASSWORD_DEFAULT)) {
                update('admins', ['password_hash' => password_hash($_POST['password'], PASSWORD_DEFAULT)], (int) $a['id']);
            }
            redirect(url('admin/'));
        }
        $_SESSION['login_fails'][] = time();
        usleep(600000);
        $error = 'Нэвтрэх нэр эсвэл нууц үг буруу байна.';
    }
}
?><!DOCTYPE html>
<html lang="mn"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow"><title>Нэвтрэх — Eco2 админ</title>
<link rel="icon" href="<?= url('assets/img/logo-symbol.svg') ?>">
<link rel="stylesheet" href="<?= asset('../admin/admin.css') ?>">
</head><body class="login-body">
<form class="login" method="post">
  <img src="<?= url('assets/img/logo-light-bg.svg') ?>" alt="Eco2" height="52">
  <h1>Админ самбар</h1>
  <?php if ($error): ?><div class="flash flash-err"><?= e($error) ?></div><?php endif; ?>
  <?= csrf_field() ?>
  <label>Нэвтрэх нэр<input name="username" required autofocus autocomplete="username"></label>
  <label>Нууц үг<input type="password" name="password" required autocomplete="current-password"></label>
  <button class="btn">Нэвтрэх</button>
  <a class="back" href="<?= url() ?>">← Сайт руу буцах</a>
</form>
</body></html>
