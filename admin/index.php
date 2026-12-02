<?php
require __DIR__ . '/_init.php';

$stats = [
    ['Бүтээгдэхүүн', (int) val('SELECT COUNT(*) FROM products WHERE is_active = 1'), 'products.php'],
    ['Шинэ хүсэлт', (int) val("SELECT COUNT(*) FROM inquiries WHERE status = 'new'"), 'inquiries.php?status=new'],
    ['Нийт хүсэлт', (int) val('SELECT COUNT(*) FROM inquiries'), 'inquiries.php'],
    ['Мэдээ авагч', (int) val('SELECT COUNT(*) FROM subscribers'), 'inquiries.php?tab=subscribers'],
];
$latest  = rows('SELECT * FROM inquiries ORDER BY id DESC LIMIT 6');
$popular = rows('SELECT id, name, views FROM products ORDER BY views DESC LIMIT 6');
$noPrice = (int) val('SELECT COUNT(*) FROM products WHERE price IS NULL AND is_active = 1');
$installLeft = is_file(ROOT_DIR . '/install.php');

admin_head('Хянах самбар', 'dashboard');
?>
<?php if ($installLeft): ?>
  <div class="flash flash-err">⚠️ <b>install.php</b> файл хостинг дээр үлдсэн байна. Аюулгүй байдлын үүднээс File Manager-ээс устгана уу.</div>
<?php endif; ?>

<div class="stats">
  <?php foreach ($stats as [$l, $n, $h]): ?>
    <a class="stat" href="<?= url('admin/' . $h) ?>"><b><?= $n ?></b><span><?= $l ?></span></a>
  <?php endforeach; ?>
</div>

<div class="quick">
  <a class="btn" href="product_edit.php">＋ Бүтээгдэхүүн нэмэх</a>
  <a class="btn btn-ghost" href="crud.php?r=banners&a=edit">＋ Баннер нэмэх</a>
  <a class="btn btn-ghost" href="crud.php?r=posts&a=edit">＋ Нийтлэл бичих</a>
  <a class="btn btn-ghost" href="settings.php">Утас, хаяг засах</a>
</div>

<?php if ($noPrice): ?>
  <p class="hint">💡 <?= $noPrice ?> бүтээгдэхүүнд үнэ оруулаагүй байна — сайт дээр "Үнийн санал авах" гэж харагдана. Үнэ оруулбал автоматаар харагдана.</p>
<?php endif; ?>

<div class="cols">
  <section class="panel">
    <div class="panel-head"><h2>Сүүлийн хүсэлтүүд</h2><a href="inquiries.php">Бүгд →</a></div>
    <?php if (!$latest): ?><p class="muted">Хүсэлт ирээгүй байна.</p><?php endif; ?>
    <table class="tbl">
      <?php foreach ($latest as $q): ?>
        <tr>
          <td><a href="inquiries.php?id=<?= $q['id'] ?>"><b>#<?= $q['id'] ?> <?= e($q['name']) ?></b></a><br><span class="muted"><?= e($q['phone']) ?></span></td>
          <td><?= $q['type'] === 'quote' ? 'Үнийн санал' : 'Холбоо барих' ?></td>
          <td><span class="st st-<?= e($q['status']) ?>"><?= e(inquiry_status($q['status'])) ?></span></td>
          <td class="muted"><?= e(date('m.d H:i', strtotime($q['created_at']))) ?></td>
        </tr>
      <?php endforeach; ?>
    </table>
  </section>
  <section class="panel">
    <div class="panel-head"><h2>Их үзэлттэй бүтээгдэхүүн</h2></div>
    <table class="tbl">
      <?php foreach ($popular as $p): ?>
        <tr><td><a href="product_edit.php?id=<?= $p['id'] ?>"><?= e($p['name']) ?></a></td><td class="num"><?= (int) $p['views'] ?> үзэлт</td></tr>
      <?php endforeach; ?>
    </table>
  </section>
</div>
<?php admin_foot(); ?>
