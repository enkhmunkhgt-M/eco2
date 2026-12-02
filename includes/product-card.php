<?php
/** Бүтээгдэхүүний карт. $p хувьсагчид бүтээгдэхүүний мөр байх ёстой. */
$pct = discount_pct($p);
$cartData = [
    'id' => (int) $p['id'], 'name' => $p['name'], 'slug' => $p['slug'],
    'img' => product_image($p), 'price' => $p['price'] ? (int) $p['price'] : null,
];
?>
<article class="card reveal">
  <a class="card-img" href="<?= url('product.php', ['slug' => $p['slug']]) ?>">
    <img src="<?= product_image($p) ?>" alt="<?= e($p['name']) ?>" loading="lazy">
    <div class="badges">
      <?php if ($pct): ?><span class="badge badge-sale">-<?= $pct ?>%</span><?php endif; ?>
      <?php if ($p['is_deal']): ?><span class="badge badge-hot">Онцгой</span><?php endif; ?>
      <?php if ($p['is_featured'] && !$p['is_deal']): ?><span class="badge">Онцлох</span><?php endif; ?>
    </div>
  </a>
  <div class="card-body">
    <?php if (!empty($p['brand_name'])): ?><span class="card-brand"><?= e($p['brand_name']) ?></span><?php endif; ?>
    <h3 class="card-title"><a href="<?= url('product.php', ['slug' => $p['slug']]) ?>"><?= e($p['name']) ?></a></h3>
    <div class="card-foot">
      <div class="price">
        <?php if ($p['price']): ?>
          <b><?= money($p['price']) ?></b>
          <?php if ($pct): ?><s><?= money($p['old_price']) ?></s><?php endif; ?>
        <?php else: ?>
          <span class="price-ask">Үнийн санал авах</span>
        <?php endif; ?>
      </div>
      <button class="add-btn" data-add-cart='<?= e(json_encode($cartData, JSON_UNESCAPED_UNICODE)) ?>' aria-label="Сагсанд нэмэх"><?= icon('cart') ?></button>
    </div>
  </div>
</article>
