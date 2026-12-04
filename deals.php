<?php
require __DIR__ . '/includes/bootstrap.php';
$items     = rows(product_select() . ' WHERE p.is_active = 1 AND p.is_deal = 1 ORDER BY ' . PRICE_ORDER);
$dealEnd   = setting('deal_end');
$pageTitle = 'Онцгой санал';
$activeNav = 'deals';
require __DIR__ . '/includes/header.php';
?>
<div class="page-head deals-head">
  <div class="container">
    <nav class="crumbs"><a href="<?= url() ?>">Нүүр</a><span>/</span><b>Онцгой санал</b></nav>
    <h1><?= icon('fire') ?> Онцгой санал</h1>
    <p class="lead"><?= e(setting('deal_text', 'Хязгаартай хугацаанд хүчинтэй урамшуулалт бүтээгдэхүүнүүд.')) ?></p>
    <?php if ($dealEnd && strtotime($dealEnd) > time()): ?>
      <div class="countdown lg" data-countdown="<?= e(date('c', strtotime($dealEnd))) ?>">
        <span>Дуусахад:</span><b data-d>00</b><i>өдөр</i><b data-h>00</b><i>цаг</i><b data-m>00</b><i>мин</i><b data-s>00</b><i>сек</i>
      </div>
    <?php endif; ?>
  </div>
</div>
<div class="container section-tight">
  <?php if ($items): ?>
    <div class="grid"><?php foreach ($items as $p) include __DIR__ . '/includes/product-card.php'; ?></div>
  <?php else: ?>
    <div class="empty"><h3>Одоогоор идэвхтэй санал алга</h3><a class="btn btn-primary" href="<?= url('products.php') ?>">Бүх бүтээгдэхүүн</a></div>
  <?php endif; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
