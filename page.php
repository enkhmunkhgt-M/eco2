<?php
require __DIR__ . '/includes/bootstrap.php';
$pg = row('SELECT * FROM pages WHERE slug = ?', [$_GET['slug'] ?? '']);
if (!$pg) http_response_code(404);
$pageTitle = $pg['title'] ?? 'Хуудас олдсонгүй';
require __DIR__ . '/includes/header.php';
?>
<div class="page-head">
  <div class="container">
    <nav class="crumbs"><a href="<?= url() ?>">Нүүр</a><span>/</span><b><?= e($pageTitle) ?></b></nav>
    <h1><?= e($pageTitle) ?></h1>
  </div>
</div>
<div class="container article-wrap">
  <div class="prose card-flat"><?= $pg ? render_text($pg['body']) : '<p>Уучлаарай, хуудас олдсонгүй.</p>' ?></div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
