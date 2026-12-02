<?php
/**
 * ============================================================
 *  СУУЛГАГЧ — нэг л удаа ажиллуулна.
 *  Суулгасны дараа энэ файлыг хостингоос УСТГААРАЙ.
 * ============================================================
 */
define('SKIP_INSTALL_CHECK', true);
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/schema.php';
require __DIR__ . '/includes/seed.php';

$lock = ROOT_DIR . '/data/installed.lock';
$errors = [];
$done = false;

// Шаардлага шалгах
$checks = [
    'PHP 8.0 буюу түүнээс дээш' => version_compare(PHP_VERSION, '8.0.0', '>='),
    'PDO ' . strtoupper(DB_DRIVER) . ' өргөтгөл' => extension_loaded(DB_DRIVER === 'mysql' ? 'pdo_mysql' : 'pdo_sqlite'),
    'mbstring өргөтгөл' => extension_loaded('mbstring'),
    'data/ хавтас бичих эрхтэй' => is_writable(ROOT_DIR . '/data'),
    'assets/uploads/ хавтас бичих эрхтэй' => is_writable(ROOT_DIR . '/assets/uploads'),
    'GD (зураг жижигрүүлэх, заавал биш)' => extension_loaded('gd'),
];
$canInstall = !in_array(false, array_slice($checks, 0, 5, true), true);
$already = is_file($lock) || (function () { try { return db_installed() && val('SELECT COUNT(*) FROM admins') > 0; } catch (Throwable $e) { return false; } })();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$already && $canInstall) {
    $user = trim($_POST['username'] ?? '');
    $pass = (string) ($_POST['password'] ?? '');
    if (!preg_match('~^[a-zA-Z0-9_.-]{3,40}$~', $user)) $errors[] = 'Нэвтрэх нэр 3-40 тэмдэгт, латин үсэг/тоо байна.';
    if (strlen($pass) < 8) $errors[] = 'Нууц үг хамгийн багадаа 8 тэмдэгт байна.';
    if ($pass !== ($_POST['password2'] ?? '')) $errors[] = 'Нууц үг таарахгүй байна.';
    if (!$errors) {
        try {
            foreach (schema_sql(DB_DRIVER) as $sql) db()->exec($sql);
            db()->beginTransaction();
            if (!empty($_POST['demo'])) seed_database();
            else {
                save_setting('site_name', 'Eco2');
                save_setting('phone', '+976 7588-0202');
                save_setting('email', 'contact@eco2.mn');
            }
            insert('admins', ['username' => $user, 'password_hash' => password_hash($pass, PASSWORD_DEFAULT), 'created_at' => date('Y-m-d H:i:s')]);
            db()->commit();
            @file_put_contents($lock, date('c'));
            $done = true;
        } catch (Throwable $e) {
            if (db()->inTransaction()) db()->rollBack();
            $errors[] = 'Алдаа: ' . $e->getMessage();
        }
    }
}
?><!DOCTYPE html>
<html lang="mn"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Eco2 — Суулгах</title>
<style>
body{font:15px/1.6 system-ui,sans-serif;background:#f6f7f3;color:#282e23;display:grid;place-items:center;min-height:100vh;margin:0;padding:20px}
.box{background:#fff;border-radius:20px;padding:34px;max-width:520px;width:100%;box-shadow:0 20px 50px -25px rgba(0,0,0,.3)}
h1{margin:0 0 4px;font-size:24px}label{display:block;font-weight:600;font-size:14px;margin-top:14px}
input[type=text],input[type=password]{width:100%;padding:12px;border:1px solid #dfe4d8;border-radius:10px;font:inherit;margin-top:6px;box-sizing:border-box}
button,.btn{display:inline-block;margin-top:20px;background:#67b92d;color:#fff;border:0;border-radius:999px;padding:13px 26px;font:600 15px system-ui;cursor:pointer;text-decoration:none}
ul{padding:0;list-style:none}li{padding:4px 0}.ok{color:#4e9a1b}.no{color:#c2410c}.err{background:#fdece6;color:#b6431c;padding:10px 14px;border-radius:10px;margin-top:10px}
.warn{background:#fff7e0;padding:12px 14px;border-radius:10px;font-size:14px;margin-top:16px}.muted{color:#7a8272;font-size:14px}
</style></head><body><div class="box">
<img src="assets/img/logo-light-bg.svg" alt="" height="48">
<?php if ($done): ?>
  <h1>✅ Амжилттай суулгалаа!</h1>
  <p>Сайт ашиглахад бэлэн боллоо.</p>
  <div class="warn"><b>Чухал:</b> Аюулгүй байдлын үүднээс хостингийн File Manager-ээс <b>install.php</b> файлыг одоо устгана уу.</div>
  <a class="btn" href="admin/">Админ самбар руу</a> &nbsp; <a href="./">Сайтыг үзэх →</a>
<?php elseif ($already): ?>
  <h1>Аль хэдийн суулгасан байна</h1>
  <p class="muted">Дахин суулгах бол data/ хавтсанд байгаа eco2.sqlite болон installed.lock файлыг устгана уу (бүх өгөгдөл устна!).</p>
  <div class="warn">install.php файлыг хостингоос устгахаа мартуузай.</div>
  <a class="btn" href="admin/">Админ самбар</a>
<?php else: ?>
  <h1>Сайт суулгах</h1>
  <p class="muted">Өгөгдлийн сан: <b><?= DB_DRIVER === 'mysql' ? 'MySQL' : 'SQLite' ?></b> (includes/config.php-д өөрчилнө)</p>
  <ul><?php foreach ($checks as $k => $v): ?><li class="<?= $v ? 'ok' : 'no' ?>"><?= $v ? '✓' : '✗' ?> <?= e($k) ?></li><?php endforeach; ?></ul>
  <?php foreach ($errors as $er): ?><div class="err"><?= e($er) ?></div><?php endforeach; ?>
  <?php if ($canInstall): ?>
  <form method="post">
    <label>Админ нэвтрэх нэр<input type="text" name="username" value="<?= e($_POST['username'] ?? 'admin') ?>" required></label>
    <label>Нууц үг (8+ тэмдэгт)<input type="password" name="password" required minlength="8"></label>
    <label>Нууц үг давтах<input type="password" name="password2" required minlength="8"></label>
    <label style="font-weight:400"><input type="checkbox" name="demo" value="1" checked> Eco2-ын бүтээгдэхүүн, ангилал, нийтлэлийг автоматаар оруулах</label>
    <button>Суулгах</button>
  </form>
  <?php else: ?><div class="err">Дээрх ✗ тэмдэгтэй шаардлагыг хангасны дараа хуудсаа шинэчилнэ үү.</div><?php endif; ?>
<?php endif; ?>
</div></body></html>
