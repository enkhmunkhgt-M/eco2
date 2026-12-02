<?php
/**
 * Нийтийн хуудасны толгой хэсэг.
 * Хуудас бүр дуудахаасаа өмнө $pageTitle, $pageDesc, $ogImage, $activeNav-ийг тохируулж болно.
 */
$siteName  = setting('site_name', 'Eco2');
$pageTitle = isset($pageTitle) ? $pageTitle . ' | ' . $siteName : $siteName . ' — ' . setting('tagline', 'Ногоон эрчим хүчний шийдэл');
$pageDesc  = $pageDesc ?? setting('meta_description', 'Нарны эрчим хүчний систем, дулааны насос, суурилуулалт, зөвлөгөө.');
$ogImage   = $ogImage ?? 'assets/img/og-default.jpg';
$activeNav = $activeNav ?? '';
$cats      = category_tree();
$phone     = setting('phone', '+976 7588-0202');

function icon(string $name, string $cls = ''): string
{
    return '<svg class="ic ' . $cls . '" aria-hidden="true"><use href="#i-' . $name . '"/></svg>';
}
?><!DOCTYPE html>
<html lang="mn">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?></title>
<meta name="description" content="<?= e($pageDesc) ?>">
<meta property="og:title" content="<?= e($pageTitle) ?>">
<meta property="og:description" content="<?= e($pageDesc) ?>">
<meta property="og:image" content="<?= e(abs_url($ogImage)) ?>">
<meta property="og:type" content="website">
<meta name="theme-color" content="#282e23">
<link rel="icon" href="<?= url('assets/img/logo-symbol.svg') ?>" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@600;700;800&display=swap&subset=cyrillic,cyrillic-ext" rel="stylesheet">
<link rel="stylesheet" href="<?= asset('css/style.css') ?>">
</head>
<body class="<?= e($bodyClass ?? '') ?>">

<!-- SVG дүрс тэмдэгтүүд -->
<svg width="0" height="0" style="position:absolute" aria-hidden="true">
  <symbol id="i-search" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" d="M11 19a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm10 2-4.35-4.35"/></symbol>
  <symbol id="i-cart" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M3 4h2l2.4 11.2a2 2 0 0 0 2 1.6h7.7a2 2 0 0 0 2-1.5L21 8H6.2M10 21a1 1 0 1 0 0-2 1 1 0 0 0 0 2Zm8 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z"/></symbol>
  <symbol id="i-phone" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2Z"/></symbol>
  <symbol id="i-mail" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" d="M4 5h16a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1Zm0 1 8 7 8-7"/></symbol>
  <symbol id="i-pin" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="2" d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21Zm0-9a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z"/></symbol>
  <symbol id="i-clock" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" d="M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18Zm0-13v4l3 2"/></symbol>
  <symbol id="i-menu" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></symbol>
  <symbol id="i-grid" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="2" d="M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z"/></symbol>
  <symbol id="i-close" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" d="M6 6l12 12M18 6 6 18"/></symbol>
  <symbol id="i-chev-r" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="m9 6 6 6-6 6"/></symbol>
  <symbol id="i-chev-l" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="m15 6-6 6 6 6"/></symbol>
  <symbol id="i-chev-d" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/></symbol>
  <symbol id="i-sun" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" d="M12 17a5 5 0 1 0 0-10 5 5 0 0 0 0 10Zm0-15v2m0 16v2M4.2 4.2l1.4 1.4m12.8 12.8 1.4 1.4M2 12h2m16 0h2M4.2 19.8l1.4-1.4M18.4 5.6l1.4-1.4"/></symbol>
  <symbol id="i-heat" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M12 3c2 3 5 5 5 9a5 5 0 0 1-10 0c0-2 1-3.5 2-4.5 0 2 1 3 2 3 0-3-1-5 1-7.5Z"/></symbol>
  <symbol id="i-bolt" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" d="M13 2 4 14h7l-1 8 9-12h-7l1-8Z"/></symbol>
  <symbol id="i-shield" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" d="M12 3 5 6v6c0 4.5 3 7.5 7 9 4-1.5 7-4.5 7-9V6l-7-3Zm-3 9 2 2 4-4"/></symbol>
  <symbol id="i-tool" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" d="M14.7 6.3a4 4 0 0 0 5 5L21 13l-8 8-3-3 8-8-1.3-1.3a4 4 0 0 1-5-5L14 2l-2.7 2.7 3.4 1.6ZM3 21l6-6"/></symbol>
  <symbol id="i-chat" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" d="M4 5h16v11H9l-5 4V5Z"/></symbol>
  <symbol id="i-leaf" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M5 19c0-9 6-14 15-14 0 9-5 15-14 15m0-1 7-7"/></symbol>
  <symbol id="i-fb" viewBox="0 0 24 24"><path fill="currentColor" d="M14 8h3V4h-3a4 4 0 0 0-4 4v2H8v4h2v8h4v-8h3l1-4h-4V8Z"/></symbol>
  <symbol id="i-ig" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="2" d="M7 3h10a4 4 0 0 1 4 4v10a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V7a4 4 0 0 1 4-4Zm5 13a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm5.5-9.5h.01"/></symbol>
  <symbol id="i-yt" viewBox="0 0 24 24"><path fill="currentColor" d="M22 8.2a3 3 0 0 0-2.1-2.1C18 5.6 12 5.6 12 5.6s-6 0-7.9.5A3 3 0 0 0 2 8.2 31 31 0 0 0 1.6 12 31 31 0 0 0 2 15.8a3 3 0 0 0 2.1 2.1c1.9.5 7.9.5 7.9.5s6 0 7.9-.5a3 3 0 0 0 2.1-2.1c.3-1.2.4-2.5.4-3.8s-.1-2.6-.4-3.8ZM10 15V9l5.2 3L10 15Z"/></symbol>
  <symbol id="i-plus" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" d="M12 5v14M5 12h14"/></symbol>
  <symbol id="i-minus" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" d="M5 12h14"/></symbol>
  <symbol id="i-trash" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M9 7V4h6v3m-8 0 1 13h8l1-13"/></symbol>
  <symbol id="i-check" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" d="m5 12 5 5 9-10"/></symbol>
  <symbol id="i-arrow-up" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M12 19V5m-6 6 6-6 6 6"/></symbol>
  <symbol id="i-fire" viewBox="0 0 24 24"><path fill="currentColor" d="M12 2c1 3.5 5 6 5 11a5 5 0 0 1-10 0c0-2.4 1.2-4 2.5-5 .2 1.8 1 2.8 2 3.2C11 8.7 11 5.7 12 2Z"/></symbol>
</svg>

<!-- Дээд мэдээллийн мөр -->
<div class="topbar">
  <div class="container topbar-in">
    <div class="topbar-l">
      <a href="tel:<?= e(preg_replace('~[^0-9+]~', '', $phone)) ?>"><?= icon('phone') ?><?= e($phone) ?></a>
      <span class="hide-sm"><?= icon('clock') ?><?= e(setting('hours', 'Даваа–Баасан 09:00–18:00')) ?></span>
    </div>
    <div class="topbar-r">
      <a class="hide-sm" href="mailto:<?= e(setting('email', 'contact@eco2.mn')) ?>"><?= icon('mail') ?><?= e(setting('email', 'contact@eco2.mn')) ?></a>
      <?php if (setting('facebook')): ?><a href="<?= e(setting('facebook')) ?>" target="_blank" rel="noopener" aria-label="Facebook"><?= icon('fb') ?></a><?php endif; ?>
      <?php if (setting('instagram')): ?><a href="<?= e(setting('instagram')) ?>" target="_blank" rel="noopener" aria-label="Instagram"><?= icon('ig') ?></a><?php endif; ?>
      <?php if (setting('youtube')): ?><a href="<?= e(setting('youtube')) ?>" target="_blank" rel="noopener" aria-label="YouTube"><?= icon('yt') ?></a><?php endif; ?>
    </div>
  </div>
</div>

<!-- Үндсэн толгой хэсэг -->
<header class="header" id="header">
  <div class="container header-in">
    <button class="icon-btn burger" data-open-drawer aria-label="Цэс нээх"><?= icon('menu') ?></button>
    <a class="logo" href="<?= url() ?>" aria-label="<?= e($siteName) ?> нүүр хуудас">
      <img src="<?= url('assets/img/logo-light-bg.svg') ?>" alt="<?= e($siteName) ?>" width="120" height="56">
    </a>

    <form class="search" action="<?= url('products.php') ?>" method="get" role="search">
      <select name="cat" aria-label="Ангилал">
        <option value="">Бүх ангилал</option>
        <?php foreach ($cats as $c): ?>
          <option value="<?= e($c['slug']) ?>" <?= (($_GET['cat'] ?? '') === $c['slug']) ? 'selected' : '' ?>><?= e($c['name']) ?></option>
        <?php endforeach; ?>
      </select>
      <input type="search" name="q" value="<?= e($_GET['q'] ?? '') ?>" placeholder="Хайх… (жишээ: агаар-агаар насос)" aria-label="Хайх">
      <button type="submit" aria-label="Хайх"><?= icon('search') ?></button>
    </form>

    <div class="header-actions">
      <a class="h-contact hide-md" href="tel:<?= e(preg_replace('~[^0-9+]~', '', $phone)) ?>">
        <span class="h-contact-ic"><?= icon('phone') ?></span>
        <span><small>Зөвлөгөө авах</small><b><?= e($phone) ?></b></span>
      </a>
      <button class="cart-btn" data-open-cart aria-label="Үнийн саналын сагс">
        <?= icon('cart') ?>
        <span class="cart-count" data-cart-count>0</span>
        <span class="cart-label hide-sm">Сагс</span>
      </button>
    </div>
  </div>

  <!-- Навигаци -->
  <nav class="nav" aria-label="Үндсэн цэс">
    <div class="container nav-in">
      <div class="mega">
        <button class="mega-btn" aria-expanded="false"><?= icon('grid') ?> Бүх ангилал <?= icon('chev-d', 'sm') ?></button>
        <div class="mega-panel">
          <?php foreach ($cats as $c): ?>
            <div class="mega-col">
              <a class="mega-title" href="<?= url('products.php', ['cat' => $c['slug']]) ?>">
                <?php if ($c['image']): ?><img src="<?= img($c['image']) ?>" alt="" loading="lazy"><?php endif; ?>
                <?= e($c['name']) ?>
              </a>
              <?php foreach ($c['children'] as $ch): ?>
                <a href="<?= url('products.php', ['cat' => $ch['slug']]) ?>"><?= e($ch['name']) ?></a>
              <?php endforeach; ?>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
      <ul class="nav-links">
        
        <?php foreach (array_slice($cats, 0, 3) as $c): ?>
          <li><a class="<?= $activeNav === $c['slug'] ? 'active' : '' ?>" href="<?= url('products.php', ['cat' => $c['slug']]) ?>"><?= e($c['name']) ?></a></li>
        <?php endforeach; ?>
        <li><a class="<?= $activeNav === 'deals' ? 'active' : '' ?> nav-hot" href="<?= url('deals.php') ?>"><?= icon('fire', 'sm') ?> Онцгой санал</a></li>
        <li><a class="<?= $activeNav === 'brands' ? 'active' : '' ?>" href="<?= url('brands.php') ?>">Брэнд</a></li>
        <li><a class="<?= $activeNav === 'blog' ? 'active' : '' ?>" href="<?= url('blog.php') ?>">Зөвлөгөө</a></li>
        <li><a class="<?= $activeNav === 'contact' ? 'active' : '' ?>" href="<?= url('contact.php') ?>">Холбоо барих</a></li>
      </ul>
    </div>
  </nav>
</header>

<!-- Гар утасны цэс -->
<div class="drawer" id="drawer" aria-hidden="true">
  <div class="drawer-panel">
    <div class="drawer-head">
      <img src="<?= url('assets/img/logo-light-bg.svg') ?>" alt="" height="40">
      <button class="icon-btn" data-close-drawer aria-label="Хаах"><?= icon('close') ?></button>
    </div>
    <form class="drawer-search" action="<?= url('products.php') ?>">
      <input type="search" name="q" placeholder="Хайх…"><button aria-label="Хайх"><?= icon('search') ?></button>
    </form>
    <a class="drawer-link" href="<?= url() ?>">Нүүр</a>
    <?php foreach ($cats as $c): ?>
      <details class="drawer-group">
        <summary><?= e($c['name']) ?> <?= icon('chev-d', 'sm') ?></summary>
        <a href="<?= url('products.php', ['cat' => $c['slug']]) ?>">Бүгдийг харах</a>
        <?php foreach ($c['children'] as $ch): ?><a href="<?= url('products.php', ['cat' => $ch['slug']]) ?>"><?= e($ch['name']) ?></a><?php endforeach; ?>
      </details>
    <?php endforeach; ?>
    <a class="drawer-link" href="<?= url('deals.php') ?>">Онцгой санал</a>
    <a class="drawer-link" href="<?= url('brands.php') ?>">Брэнд</a>
    <a class="drawer-link" href="<?= url('blog.php') ?>">Зөвлөгөө</a>
    <a class="drawer-link" href="<?= url('contact.php') ?>">Холбоо барих</a>
    <a class="btn btn-primary btn-block" href="tel:<?= e(preg_replace('~[^0-9+]~', '', $phone)) ?>"><?= icon('phone') ?> <?= e($phone) ?></a>
  </div>
</div>

<!-- Сагсны хажуу цонх -->
<aside class="cart-drawer" id="cartDrawer" aria-hidden="true" data-base="<?= e(base_path()) ?>">
  <div class="cart-panel">
    <div class="drawer-head">
      <h3>Үнийн саналын сагс</h3>
      <button class="icon-btn" data-close-cart aria-label="Хаах"><?= icon('close') ?></button>
    </div>
    <div class="cart-items" data-cart-list></div>
    <div class="cart-foot">
      <div class="cart-total" data-cart-total></div>
      <a class="btn btn-primary btn-block" href="<?= url('cart.php') ?>">Үнийн санал авах</a>
      <p class="muted small">Бүртгэл шаардлагагүй. Манай инженер тантай холбогдож, тохирох шийдлийг санал болгоно.</p>
    </div>
  </div>
</aside>
<div class="toast" id="toast" role="status" aria-live="polite"></div>

<main id="main">
