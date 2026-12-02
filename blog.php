<?php
require __DIR__ . '/includes/bootstrap.php';
$page    = max(1, (int) ($_GET['page'] ?? 1));
$per     = 9;
$total   = (int) val('SELECT COUNT(*) FROM posts WHERE is_published = 1');
$pages   = max(1, (int) ceil($total / $per));
$posts   = rows('SELECT * FROM posts WHERE is_published = 1 ORDER BY published_at DESC, id DESC LIMIT ' . $per . ' OFFSET ' . (($page - 1) * $per));
$pageTitle = 'Зөвлөгөө, мэдээ';
$activeNav = 'blog';
require __DIR__ . '/includes/header.php';
?>
<div class="page-head">
  <div class="container">
    <nav class="crumbs"><a href="<?= url() ?>">Нүүр</a><span>/</span><b>Зөвлөгөө, мэдээ</b></nav>
    <h1>Зөвлөгөө, мэдээ</h1>
    <p class="lead">Нарны эрчим хүч, дулааны насос, эрчим хүчний хэмнэлтийн талаарх хэрэгтэй мэдээлэл.</p>
  </div>
</div>
<div class="container section-tight">
  <?php if ($posts): ?>
    <div class="post-grid"><?php foreach ($posts as $post) include __DIR__ . '/includes/post-card.php'; ?></div>
    <?php if ($pages > 1): ?><nav class="pager"><?php for ($i = 1; $i <= $pages; $i++): ?><a class="<?= $i === $page ? 'on' : '' ?>" href="<?= url('blog.php', ['page' => $i]) ?>"><?= $i ?></a><?php endfor; ?></nav><?php endif; ?>
  <?php else: ?>
    <div class="empty"><h3>Нийтлэл удахгүй нэмэгдэнэ</h3></div>
  <?php endif; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
