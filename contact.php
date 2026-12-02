<?php
require __DIR__ . '/includes/bootstrap.php';

$sent = false;
$errors = [];
$old = ['name' => '', 'phone' => '', 'email' => '', 'message' => '', 'topic' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $old = array_map(fn($v) => trim((string) $v), array_intersect_key($_POST, $old) + $old);
    if (!empty($_POST['website'])) { $sent = true; } // spam хамгаалалт (honeypot)
    else {
        if (mb_strlen($old['name']) < 2) $errors[] = 'Нэрээ оруулна уу.';
        if (!preg_match('~^[0-9+\-\s]{8,}$~', $old['phone'])) $errors[] = 'Утасны дугаараа зөв оруулна уу.';
        if ($old['email'] !== '' && !filter_var($old['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Имэйл хаяг буруу байна.';
        if (!$errors) {
            insert('inquiries', [
                'type' => 'contact', 'name' => mb_substr($old['name'], 0, 120), 'phone' => mb_substr($old['phone'], 0, 40),
                'email' => mb_substr($old['email'], 0, 160), 'message' => mb_substr(($old['topic'] ? '[' . $old['topic'] . "] " : '') . $old['message'], 0, 5000),
                'items' => '', 'total' => 0, 'status' => 'new', 'ip' => $_SERVER['REMOTE_ADDR'] ?? '', 'created_at' => date('Y-m-d H:i:s'),
            ]);
            notify_admin('Шинэ хүсэлт: ' . $old['name'], "Нэр: {$old['name']}\nУтас: {$old['phone']}\nИмэйл: {$old['email']}\nСэдэв: {$old['topic']}\n\n{$old['message']}");
            $sent = true;
        }
    }
}

$pageTitle = 'Холбоо барих';
$activeNav = 'contact';
$phone = setting('phone', '+976 7588-0202');
$addr  = setting('address', 'Улаанбаатар хот, Чингэлтэй дүүрэг, 1-р хороо, JJ Tower, 10 давхар');
require __DIR__ . '/includes/header.php';
?>
<div class="page-head">
  <div class="container">
    <nav class="crumbs"><a href="<?= url() ?>">Нүүр</a><span>/</span><b>Холбоо барих</b></nav>
    <h1>Холбоо барих</h1>
    <p class="lead">Асуулт, үнийн санал, суурилуулалтын хүсэлтээ илгээгээрэй. Бид 1 ажлын өдрийн дотор хариу өгнө.</p>
  </div>
</div>
<div class="container contact">
  <div class="contact-info">
    <div class="info-card"><?= icon('phone') ?><div><small>Утас</small><a href="tel:<?= e(preg_replace('~[^0-9+]~', '', $phone)) ?>"><?= e($phone) ?></a></div></div>
    <div class="info-card"><?= icon('mail') ?><div><small>Имэйл</small><a href="mailto:<?= e(setting('email', 'contact@eco2.mn')) ?>"><?= e(setting('email', 'contact@eco2.mn')) ?></a></div></div>
    <div class="info-card"><?= icon('pin') ?><div><small>Хаяг</small><span><?= e($addr) ?></span></div></div>
    <div class="info-card"><?= icon('clock') ?><div><small>Цагийн хуваарь</small><span><?= e(setting('hours', 'Даваа–Баасан 09:00–18:00')) ?></span></div></div>
    <div class="map"><iframe title="Байршил" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="https://maps.google.com/maps?q=<?= urlencode(setting('map_query', 'JJ Tower Ulaanbaatar')) ?>&z=16&output=embed"></iframe></div>
  </div>

  <div class="form-card">
    <?php if ($sent): ?>
      <div class="success">
        <span class="success-ic"><?= icon('check') ?></span>
        <h2>Баярлалаа!</h2>
        <p>Таны хүсэлтийг хүлээж авлаа. Манай ажилтан удахгүй тантай холбогдоно.</p>
        <a class="btn btn-primary" href="<?= url('products.php') ?>">Бүтээгдэхүүн үзэх</a>
      </div>
    <?php else: ?>
      <h2>Хүсэлт илгээх</h2>
      <?php foreach ($errors as $er): ?><div class="flash flash-err"><?= e($er) ?></div><?php endforeach; ?>
      <form method="post" class="form">
        <?= csrf_field() ?>
        <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
        <div class="row2">
          <label>Нэр *<input name="name" required value="<?= e($old['name']) ?>"></label>
          <label>Утас *<input name="phone" type="tel" required value="<?= e($old['phone']) ?>" placeholder="9911-2233"></label>
        </div>
        <label>Имэйл<input name="email" type="email" value="<?= e($old['email']) ?>"></label>
        <label>Сэдэв
          <select name="topic">
            <?php foreach (['Нарны систем', 'Дулааны насос', 'Суурилуулалт', 'Засвар үйлчилгээ', 'Бусад'] as $t): ?>
              <option <?= $old['topic'] === $t ? 'selected' : '' ?>><?= $t ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <label>Мессеж<textarea name="message" rows="5" placeholder="Байшингийн талбай, одоогийн халаалт, сонирхож буй систем…"><?= e($old['message']) ?></textarea></label>
        <button class="btn btn-primary btn-lg btn-block">Илгээх</button>
      </form>
    <?php endif; ?>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
