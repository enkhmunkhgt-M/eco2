<?php
/** Админ самбарын загвар (толгой, хажуу цэс, хөл) */

function admin_head(string $title, string $active = ''): void
{
    $newInq = 0;
    try { $newInq = (int) val("SELECT COUNT(*) FROM inquiries WHERE status = 'new'"); } catch (Throwable $e) {}
    $menu = [
        'dashboard' => ['index.php', 'Хянах самбар', 'M3 13h8V3H3zm10 8h8V11h-8zM3 21h8v-6H3zm10-18v6h8V3z'],
        'products' => ['products.php', 'Бүтээгдэхүүн', 'M21 8 12 3 3 8v8l9 5 9-5zM3 8l9 5 9-5M12 13v8'],
        'categories' => ['crud.php?r=categories', 'Ангилал', 'M4 4h7v7H4zM13 4h7v7h-7zM4 13h7v7H4zM13 13h7v7h-7z'],
        'brands' => ['crud.php?r=brands', 'Брэнд', 'M20 12 12 20 4 12V4h8z M8 8h.01'],
        'banners' => ['crud.php?r=banners', 'Нүүрний баннер', 'M3 5h18v14H3zM3 15l5-5 5 5 3-3 5 5'],
        'inquiries' => ['inquiries.php', 'Хүсэлтүүд', 'M4 5h16v11H9l-5 4z'],
        'posts' => ['crud.php?r=posts', 'Зөвлөгөө, мэдээ', 'M5 4h14v16H5zM8 8h8M8 12h8M8 16h5'],
        'pages' => ['crud.php?r=pages', 'Мэдээллийн хуудас', 'M6 3h9l4 4v14H6zM14 3v5h5'],
        'settings' => ['settings.php', 'Тохиргоо', 'M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm7.4-3a7.4 7.4 0 0 0-.1-1.2l2-1.6-2-3.4-2.4 1a7.6 7.6 0 0 0-2-1.2L14.5 3h-4l-.4 2.6a7.6 7.6 0 0 0-2 1.2l-2.4-1-2 3.4 2 1.6a7.4 7.4 0 0 0 0 2.4l-2 1.6 2 3.4 2.4-1a7.6 7.6 0 0 0 2 1.2l.4 2.6h4l.4-2.6a7.6 7.6 0 0 0 2-1.2l2.4 1 2-3.4-2-1.6c.1-.4.1-.8.1-1.2Z'],
        'account' => ['account.php', 'Миний бүртгэл', 'M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm-8 9a8 8 0 0 1 16 0'],
    ];
    ?><!DOCTYPE html>
<html lang="mn"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title><?= e($title) ?> — Eco2 админ</title>
<link rel="icon" href="<?= url('assets/img/logo-symbol.svg') ?>">
<link rel="stylesheet" href="<?= asset('../admin/admin.css') ?>">
</head><body>
<aside class="side" id="side">
  <a class="side-logo" href="<?= url('admin/') ?>"><img src="<?= url('assets/img/logo-dark-bg.svg') ?>" alt="Eco2" height="34"><span>Админ</span></a>
  <nav>
    <?php foreach ($menu as $key => [$href, $label, $path]): ?>
      <a class="<?= $active === $key ? 'on' : '' ?>" href="<?= url('admin/' . $href) ?>">
        <svg viewBox="0 0 24 24"><path d="<?= $path ?>"/></svg><?= $label ?>
        <?php if ($key === 'inquiries' && $newInq): ?><b class="pill"><?= $newInq ?></b><?php endif; ?>
      </a>
    <?php endforeach; ?>
  </nav>
  <div class="side-foot">
    <a href="<?= url() ?>" target="_blank">↗ Сайтыг үзэх</a>
    <a href="<?= url('admin/logout.php') ?>">⎋ Гарах</a>
  </div>
</aside>
<div class="main">
  <header class="top">
    <button class="burger" onclick="document.getElementById('side').classList.toggle('open')" aria-label="Цэс">☰</button>
    <h1><?= e($title) ?></h1>
    <span class="who">👤 <?= e(admin()['username'] ?? '') ?></span>
  </header>
  <div class="content">
  <?= flashes() ?>
<?php
}

function admin_foot(): void
{
    ?>
  </div>
</div>
<script src="<?= asset('../admin/admin.js') ?>"></script>
</body></html>
<?php
}
