<article class="post-card reveal">
  <a class="post-img" href="<?= url('post.php', ['slug' => $post['slug']]) ?>"><img src="<?= img($post['cover']) ?>" alt="<?= e($post['title']) ?>" loading="lazy"></a>
  <div class="post-body">
    <time><?= e(date('Y.m.d', strtotime($post['published_at'] ?: $post['created_at']))) ?></time>
    <h3><a href="<?= url('post.php', ['slug' => $post['slug']]) ?>"><?= e($post['title']) ?></a></h3>
    <p><?= e(excerpt($post['excerpt'] ?: $post['body'], 120)) ?></p>
  </div>
</article>
