<?php
require __DIR__ . '/includes/bootstrap.php';
$post = row('SELECT * FROM posts WHERE slug = ? AND is_published = 1', [$_GET['slug'] ?? '']);
if (!$post) { http_response_code(404); }
$pageTitle = $post['title'] ?? 'Олдсонгүй';
$pageDesc  = $post ? excerpt($post['excerpt'] ?: $post['body'], 160) : null;
$ogImage   = $post['cover'] ?? null;
$activeNav = 'blog';
$more = $post ? rows('SELECT * FROM posts WHERE is_published = 1 AND id <> ? ORDER BY published_at DESC LIMIT 3', [$post['id']]) : [];
require __DIR__ . '/includes/header.php';
?>
<div class="container article-wrap">
  <?php if ($post): ?>
    <nav class="crumbs"><a href="<?= url() ?>">Нүүр</a><span>/</span><a href="<?= url('blog.php') ?>">Зөвлөгөө</a><span>/</span><b><?= e($post['title']) ?></b></nav>
    <article class="article">
      <time><?= e(date('Y.m.d', strtotime($post['published_at'] ?: $post['created_at']))) ?></time>
      <h1><?= e($post['title']) ?></h1>
      <?php if ($post['cover']): ?><img class="article-cover" src="<?= img($post['cover']) ?>" alt="<?= e($post['title']) ?>"><?php endif; ?>
      <div class="prose"><?= render_text($post['body']) ?></div>
    </article>
    <?php if ($more): ?>
      <section class="section"><div class="sec-head"><h2>Бусад нийтлэл</h2></div><div class="post-grid"><?php foreach ($more as $post) include __DIR__ . '/includes/post-card.php'; ?></div></section>
    <?php endif; ?>
  <?php else: ?>
    <div class="empty"><h3>Нийтлэл олдсонгүй</h3><a class="btn btn-primary" href="<?= url('blog.php') ?>">Бүх нийтлэл</a></div>
  <?php endif; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
