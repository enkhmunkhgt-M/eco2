<?php
require __DIR__ . '/includes/bootstrap.php';
$brands = rows('SELECT b.*, (SELECT COUNT(*) FROM products p WHERE p.brand_id = b.id AND p.is_active = 1) AS cnt FROM brands b WHERE b.is_active = 1 ORDER BY b.sort, b.name');
$pageTitle = 'Брэндүүд';
$activeNav = 'brands';
require __DIR__ . '/includes/header.php';
?>
<div class="page-head">
  <div class="container">
    <nav class="crumbs"><a href="<?= url() ?>">Нүүр</a><span>/</span><b>Брэнд</b></nav>
    <h1>Албан ёсны брэндүүд</h1>
    <p class="lead">Бид дэлхийд хүлээн зөвшөөрөгдсөн үйлдвэрлэгчдийн бүтээгдэхүүнийг албан ёсны баталгаатай нийлүүлдэг.</p>
  </div>
</div>
<div class="container section-tight">
  <div class="brand-cards">
    <?php foreach ($brands as $b): ?>
      <a class="brand-card reveal" href="<?= url('products.php', ['brand' => $b['slug']]) ?>">
        <div class="brand-card-logo"><?php if ($b['logo']): ?><img src="<?= img($b['logo']) ?>" alt="<?= e($b['name']) ?>"><?php else: ?><span class="brand-word"><?= e($b['name']) ?></span><?php endif; ?></div>
        <p><?= e($b['description']) ?></p>
        <span class="link"><?= (int) $b['cnt'] ?> бүтээгдэхүүн үзэх <?= icon('chev-r', 'sm') ?></span>
      </a>
    <?php endforeach; ?>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
