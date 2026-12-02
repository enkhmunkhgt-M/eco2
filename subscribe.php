<?php
require __DIR__ . '/includes/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $email = trim((string) ($_POST['email'] ?? ''));
    if (empty($_POST['website']) && filter_var($email, FILTER_VALIDATE_EMAIL)
        && !val('SELECT COUNT(*) FROM subscribers WHERE email = ?', [$email])) {
        insert('subscribers', ['email' => mb_substr($email, 0, 160), 'created_at' => date('Y-m-d H:i:s')]);
    }
}
$back = $_SERVER['HTTP_REFERER'] ?? url();
if (parse_url($back, PHP_URL_HOST) && parse_url($back, PHP_URL_HOST) !== ($_SERVER['HTTP_HOST'] ?? '')) $back = url();
redirect($back . (str_contains($back, '?') ? '&' : '?') . 'subscribed=1');
