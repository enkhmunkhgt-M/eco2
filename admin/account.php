<?php
/** Нууц үг солих, нэмэлт админ хэрэглэгч үүсгэх */
require __DIR__ . '/_init.php';
$me = admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $act = $_POST['action'] ?? '';
    if ($act === 'password') {
        $cur = row('SELECT * FROM admins WHERE id = ?', [$me['id']]);
        $new = (string) ($_POST['new'] ?? '');
        if (!password_verify((string) ($_POST['current'] ?? ''), $cur['password_hash'])) flash('Одоогийн нууц үг буруу байна.', 'err');
        elseif (strlen($new) < 8) flash('Шинэ нууц үг хамгийн багадаа 8 тэмдэгт байна.', 'err');
        elseif ($new !== ($_POST['new2'] ?? '')) flash('Шинэ нууц үг таарахгүй байна.', 'err');
        else { update('admins', ['password_hash' => password_hash($new, PASSWORD_DEFAULT)], (int) $me['id']); flash('Нууц үг солигдлоо.'); }
    }
    if ($act === 'add') {
        $u = trim($_POST['username'] ?? '');
        $pw = (string) ($_POST['password'] ?? '');
        if (!preg_match('~^[a-zA-Z0-9_.-]{3,40}$~', $u)) flash('Нэвтрэх нэр 3-40 латин үсэг/тоо байна.', 'err');
        elseif (strlen($pw) < 8) flash('Нууц үг хамгийн багадаа 8 тэмдэгт.', 'err');
        elseif (val('SELECT COUNT(*) FROM admins WHERE username = ?', [$u])) flash('Ийм нэртэй хэрэглэгч байна.', 'err');
        else { insert('admins', ['username' => $u, 'password_hash' => password_hash($pw, PASSWORD_DEFAULT), 'created_at' => date('Y-m-d H:i:s')]); flash('Шинэ админ нэмэгдлээ.'); }
    }
    if ($act === 'remove') {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id === (int) $me['id']) flash('Өөрийгөө устгах боломжгүй.', 'err');
        else { delete_row('admins', $id); flash('Хэрэглэгч устгагдлаа.'); }
    }
    redirect('account.php');
}

$admins = rows('SELECT id, username, created_at FROM admins ORDER BY id');
admin_head('Миний бүртгэл', 'account');
?>
<div class="cols">
  <form method="post" class="panel">
    <?= csrf_field() ?><input type="hidden" name="action" value="password">
    <h3>Нууц үг солих</h3>
    <label class="f">Одоогийн нууц үг<input type="password" name="current" required autocomplete="current-password"></label>
    <label class="f">Шинэ нууц үг (8+ тэмдэгт)<input type="password" name="new" required minlength="8" autocomplete="new-password"></label>
    <label class="f">Шинэ нууц үг давтах<input type="password" name="new2" required minlength="8" autocomplete="new-password"></label>
    <button class="btn">Солих</button>
  </form>
  <div class="panel">
    <h3>Админ хэрэглэгчид</h3>
    <table class="tbl">
      <?php foreach ($admins as $a): ?>
        <tr><td><b><?= e($a['username']) ?></b><?= $a['id'] == $me['id'] ? ' <span class="tag">Та</span>' : '' ?></td><td class="muted"><?= e($a['created_at']) ?></td>
          <td class="actions"><?php if ($a['id'] != $me['id']): ?><form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="remove"><input type="hidden" name="id" value="<?= $a['id'] ?>"><button class="linkbtn" data-confirm="Устгах уу?">Устгах</button></form><?php endif; ?></td></tr>
      <?php endforeach; ?>
    </table>
    <form method="post" class="inline-form">
      <?= csrf_field() ?><input type="hidden" name="action" value="add">
      <h3>Шинэ админ нэмэх</h3>
      <label class="f">Нэвтрэх нэр<input name="username" required></label>
      <label class="f">Нууц үг<input type="password" name="password" required minlength="8" autocomplete="new-password"></label>
      <button class="btn btn-ghost">Нэмэх</button>
    </form>
  </div>
</div>
<?php admin_foot(); ?>
